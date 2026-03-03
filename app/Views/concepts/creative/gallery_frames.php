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
    <link href="https://fonts.googleapis.com/css2?family=Satisfy&family=Karla:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Karla',sans-serif;background:#fefcf9}.font-display{font-family:'Satisfy',cursive}.frame{border:8px solid #f5f0e5;box-shadow:0 0 0 2px #ddd,0 4px 20px rgba(0,0,0,0.1)}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-4xl mx-auto">
    <div class="frame p-8 md:p-12 bg-white text-center">
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--primary)]">Save the Date</p>
        <h1 class="font-display text-5xl md:text-7xl mt-6 text-[var(--primary)]"><?=esc($groomName)?> & <?=esc($brideName)?></h1>
        <p class="mt-6 text-lg"><?=esc($settings['main_date']??'')?></p>
        <?php if(!empty($settings['cover_image'])): ?><img src="<?=esc($settings['cover_image'])?>" class="w-full h-64 md:h-96 object-cover mt-8"><?php endif; ?>
    </div>
    <div class="grid md:grid-cols-2 gap-8 mt-8">
        <div class="frame p-8 bg-white text-center"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 mx-auto object-cover"><?php endif; ?><h3 class="font-display text-3xl mt-6"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm text-[var(--primary)]"><?=esc($settings['groom_child_order']??'')?></p></div>
        <div class="frame p-8 bg-white text-center"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 mx-auto object-cover"><?php endif; ?><h3 class="font-display text-3xl mt-6"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm text-[var(--primary)]"><?=esc($settings['bride_child_order']??'')?></p></div>
    </div>
    <?php if(!empty($events)): ?>
    <div class="frame p-8 bg-white mt-8">
        <h2 class="font-display text-4xl text-center text-[var(--primary)] mb-8">Wedding Events</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <?php foreach($events as $e): ?><div class="text-center p-6 border border-[var(--primary)]/20"><h3 class="font-display text-2xl"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--primary)]"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php if(!empty($galleries)): ?>
    <div class="grid grid-cols-3 gap-4 mt-8"><?php foreach(array_slice($galleries,0,6) as $g): ?><div class="frame p-2 bg-white"><img src="<?=esc($g['image_path'])?>" class="w-full aspect-square object-cover"></div><?php endforeach; ?></div>
    <?php endif; ?>
    <div class="frame p-8 bg-white mt-8">
        <h2 class="font-display text-4xl text-center text-[var(--primary)] mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="max-w-md mx-auto space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border" required>
            <select name="status" class="w-full p-4 border"><option value="attending">Yes, I'll be there</option><option value="not_attending">Sorry, can't make it</option></select>
            <button class="w-full p-4 bg-[var(--primary)] text-white">Send RSVP</button>
        </form>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
