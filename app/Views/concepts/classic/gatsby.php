<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'gold');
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
    <link href="https://fonts.googleapis.com/css2?family=Yeseva+One&family=Josefin+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--gold:var(--primary)}body{font-family:'Josefin Sans',sans-serif;background:#1a1a2e;color:#fff}.font-display{font-family:'Yeseva One',serif}.gatsby{border:2px solid var(--gold);position:relative}.gatsby::before{content:'';position:absolute;inset:4px;border:1px solid var(--gold)}</style>
</head>
<body class="min-h-screen">
<section class="min-h-screen flex items-center justify-center px-6">
    <div class="gatsby p-12 md:p-16 text-center max-w-lg">
        <p class="text-sm tracking-[0.5em] text-[var(--gold)]">THE ROARING TWENTIES</p>
        <h1 class="font-display text-5xl md:text-6xl mt-8 text-[var(--gold)]"><?=esc($groomName)?></h1>
        <p class="text-3xl my-4 text-[var(--gold)]">&</p>
        <h1 class="font-display text-5xl md:text-6xl text-[var(--gold)]"><?=esc($brideName)?></h1>
        <div class="my-8 flex justify-center gap-4"><span class="text-[var(--gold)]">◆</span><span class="text-[var(--gold)]">◆</span><span class="text-[var(--gold)]">◆</span></div>
        <p><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="gatsby p-8"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover border-2 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-2xl mt-6 text-[var(--gold)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="gatsby p-8"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover border-2 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-2xl mt-6 text-[var(--gold)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-4xl text-[var(--gold)] mb-12">◆ EVENTS ◆</h2><div class="max-w-2xl mx-auto space-y-6"><?php foreach($events as $e): ?><div class="gatsby p-6"><h3 class="font-display text-xl text-[var(--gold)]"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm opacity-70"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto gatsby p-8"><h2 class="font-display text-3xl text-center text-[var(--gold)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-transparent border border-[var(--gold)] text-center" required><select name="status" class="w-full p-4 bg-transparent border border-[var(--gold)] text-center"><option value="attending" class="text-black">Yes</option><option value="not_attending" class="text-black">No</option></select><button class="w-full p-4 bg-[var(--gold)] text-black">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-xl text-[var(--gold)]"><?=esc($groomName)?> ◆ <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
