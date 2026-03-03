<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'rose');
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
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Comic Neue',cursive;background:#fff5f5}.font-display{font-family:'Bangers',cursive}.panel{border:3px solid #222;background:#fff}.speech{background:#fff;border:2px solid #222;border-radius:20px;position:relative}.speech:after{content:'';position:absolute;bottom:-10px;left:20px;border-width:10px 10px 0;border-style:solid;border-color:#222 transparent}</style>
</head>
<body class="p-4">
<div class="max-w-2xl mx-auto space-y-4">
    <div class="panel p-6 text-center bg-yellow-100">
        <h1 class="font-display text-4xl tracking-wider">💥 WEDDING ANNOUNCEMENT! 💥</h1>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="panel p-4">
            <?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-full h-40 object-cover"><?php endif; ?>
            <div class="speech p-3 mt-4"><p class="font-bold"><?=esc($settings['groom_name']??'')?></p><p class="text-sm">"I found my superhero!"</p></div>
        </div>
        <div class="panel p-4">
            <?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-full h-40 object-cover"><?php endif; ?>
            <div class="speech p-3 mt-4"><p class="font-bold"><?=esc($settings['bride_name']??'')?></p><p class="text-sm">"Together forever!"</p></div>
        </div>
    </div>
    <div class="panel p-6 text-center bg-blue-100">
        <p class="font-display text-3xl"><?=esc($groomName)?> 💕 <?=esc($brideName)?></p>
        <p class="mt-2 font-bold"><?=esc($settings['main_date']??'')?></p>
    </div>
    <?php if(!empty($events)): ?>
    <div class="panel p-6 bg-green-100">
        <h2 class="font-display text-2xl text-center mb-4">📅 THE EVENTS!</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <?php foreach($events as $e): ?>
            <div class="panel p-4 bg-white">
                <h3 class="font-display text-lg"><?=esc($e['title']??'')?></h3>
                <p><?=esc($e['date']??'')?></p>
                <p class="text-xl font-bold text-[var(--primary)]"><?=esc($e['time']??'')?></p>
                <p class="text-sm"><?=esc($e['location']??'')?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <div class="panel p-6 bg-pink-100">
        <h2 class="font-display text-2xl text-center mb-4">💌 RSVP TIME!</h2>
        <form action="/rsvp" method="POST" class="max-w-sm mx-auto space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="YOUR NAME, HERO!" value="<?=esc($guest['name']??'')?>" class="w-full p-4 panel font-bold" required>
            <select name="status" class="w-full p-4 panel">
                <option value="attending">✅ I'M IN!</option>
                <option value="not_attending">❌ CAN'T MAKE IT</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white panel font-display text-xl">POW! SEND IT! 💥</button>
        </form>
    </div>
    <div class="panel p-4 text-center bg-yellow-100">
        <p class="font-display text-xl">TO BE CONTINUED... AT THE WEDDING! 🎊</p>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
