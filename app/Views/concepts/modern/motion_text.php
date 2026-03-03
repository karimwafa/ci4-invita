<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'stone');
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
    <link href="https://fonts.googleapis.com/css2?family=Rubik+Moonrocks&family=Outfit:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Outfit',sans-serif;background:#111}.font-display{font-family:'Rubik Moonrocks',cursive}</style>
</head>
<body class="text-white min-h-screen">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div>
        <p class="text-sm tracking-[0.5em] text-[var(--primary)] mb-8 animate-pulse">WEDDING</p>
        <h1 class="font-display text-6xl md:text-9xl leading-tight"><?=esc($groomName)?></h1>
        <h1 class="font-display text-6xl md:text-9xl leading-tight text-[var(--primary)]"><?=esc($brideName)?></h1>
        <p class="mt-12 text-lg opacity-70"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-2 border-[var(--primary)]"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-2 border-[var(--primary)]"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6"><h2 class="font-display text-4xl text-center mb-12">EVENTS</h2><div class="max-w-2xl mx-auto space-y-6"><?php foreach($events as $e): ?><div class="p-6 border border-[var(--primary)]/30 text-center"><h3 class="font-display text-xl text-[var(--primary)]"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm opacity-70"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<?php if(!empty($galleries)): ?><section class="py-20 px-6"><div class="max-w-4xl mx-auto grid grid-cols-3 gap-2"><?php foreach($galleries as $g): ?><img src="<?=esc($g['image_path'])?>" class="w-full aspect-square object-cover opacity-80 hover:opacity-100 transition"><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto"><h2 class="font-display text-4xl text-center mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-white/10 border border-[var(--primary)]/30 rounded" required><select name="status" class="w-full p-4 bg-white/10 border border-[var(--primary)]/30 rounded"><option value="attending" class="text-black">Yes</option><option value="not_attending" class="text-black">No</option></select><button class="w-full p-4 bg-[var(--primary)] rounded font-bold">SEND</button></form></div></section>
<footer class="py-8 text-center opacity-50"><p><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
