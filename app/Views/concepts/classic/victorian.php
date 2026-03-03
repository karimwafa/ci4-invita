<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'burgundy');
$groomName = $settings['groom_nickname'] ?? $settings['groom_name'] ?? 'Groom';
$brideName = $settings['bride_nickname'] ?? $settings['bride_name'] ?? 'Bride';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($wedding['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display+SC:wght@400;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--wine:var(--primary)}body{font-family:'Lato',sans-serif;background:#fefaf5}.font-display{font-family:'Playfair Display SC',serif}.victorian{border:3px double var(--wine);position:relative}.victorian::before,.victorian::after{content:'❧';position:absolute;font-size:20px;color:var(--wine)}.victorian::before{top:-15px;left:50%;transform:translateX(-50%)}.victorian::after{bottom:-15px;left:50%;transform:translateX(-50%) rotate(180deg)}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center px-6">
    <div class="victorian p-12 md:p-16 text-center max-w-lg bg-white">
        <p class="text-sm tracking-[0.3em] text-[var(--wine)]">MR. & MRS.</p>
        <h1 class="font-display text-4xl md:text-5xl mt-8 text-[var(--wine)]"><?=esc(strtoupper($groomName))?></h1>
        <p class="text-2xl my-4 text-[var(--wine)]">&</p>
        <h1 class="font-display text-4xl md:text-5xl text-[var(--wine)]"><?=esc(strtoupper($brideName))?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="victorian p-8 bg-white"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--wine)]"><?php endif; ?><h3 class="font-display text-xl mt-6 text-[var(--wine)]"><?=esc(strtoupper($settings['groom_name']??''))?></h3></div>
    <div class="victorian p-8 bg-white"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--wine)]"><?php endif; ?><h3 class="font-display text-xl mt-6 text-[var(--wine)]"><?=esc(strtoupper($settings['bride_name']??''))?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 bg-[var(--wine)] text-white text-center"><h2 class="font-display text-3xl mb-12">CEREMONY & RECEPTION</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white/10"><h3 class="font-display text-xl"><?=esc(strtoupper($e['title']??''))?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-2xl font-bold"><?=esc($e['time']??'')?></p><p class="text-sm opacity-80 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto victorian p-8 bg-white"><h2 class="font-display text-2xl text-center text-[var(--wine)] mb-8">KINDLY RESPOND</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[var(--wine)]" required><select name="status" class="w-full p-4 border border-[var(--wine)]"><option value="attending">Accept with Pleasure</option><option value="not_attending">Decline with Regret</option></select><button class="w-full p-4 bg-[var(--wine)] text-white">Reply</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-xl text-[var(--wine)]"><?=esc(strtoupper($groomName))?> ❧ <?=esc(strtoupper($brideName))?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
