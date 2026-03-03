<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'stone');
$groomName = $settings['groom_nickname'] ?? $settings['groom_name'] ?? 'Groom';
$brideName = $settings['bride_nickname'] ?? $settings['bride_name'] ?? 'Bride';
$initials = strtoupper(substr($groomName,0,1) . substr($brideName,0,1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($wedding['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=Cormorant:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Cormorant',serif;background:#faf8f5}.font-display{font-family:'Cinzel',serif}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div>
        <div class="w-48 h-48 mx-auto rounded-full border-4 border-[var(--primary)] flex items-center justify-center mb-12">
            <span class="font-display text-6xl text-[var(--primary)]"><?=$initials?></span>
        </div>
        <h1 class="font-display text-4xl md:text-5xl tracking-wider"><?=esc($groomName)?></h1>
        <p class="text-[var(--primary)] text-2xl my-4">&</p>
        <h1 class="font-display text-4xl md:text-5xl tracking-wider"><?=esc($brideName)?></h1>
        <p class="mt-8 text-lg"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover"><?php endif; ?><h3 class="font-display text-xl mt-6"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm text-[var(--primary)]"><?=esc($settings['groom_child_order']??'')?></p></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover"><?php endif; ?><h3 class="font-display text-xl mt-6"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm text-[var(--primary)]"><?=esc($settings['bride_child_order']??'')?></p></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 bg-[var(--primary)]/5 text-center"><h2 class="font-display text-3xl mb-12">Events</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white shadow-sm"><h3 class="font-display"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--primary)]"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-3xl mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border" required><select name="status" class="w-full p-4 border"><option value="attending">Attending</option><option value="not_attending">Not Attending</option></select><button class="w-full p-4 bg-[var(--primary)] text-white">Send</button></form></div></section>
<footer class="py-12 text-center"><div class="w-24 h-24 mx-auto rounded-full border-2 border-[var(--primary)] flex items-center justify-center"><span class="font-display text-2xl text-[var(--primary)]"><?=$initials?></span></div></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
