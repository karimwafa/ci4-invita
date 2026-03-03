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
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&family=Courier+Prime&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Courier Prime',monospace;background:#f5f1e8}.font-display{font-family:'Special Elite',cursive}.paper{background:#fff;box-shadow:2px 2px 10px rgba(0,0,0,0.1)}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-2xl mx-auto paper">
    <header class="border-b-4 border-black p-4">
        <h1 class="text-4xl font-bold text-center">THE WEDDING GAZETTE</h1>
        <p class="text-center text-sm mt-2"><?=esc($settings['main_date']??'')?> | Vol. 1 | FREE</p>
    </header>
    <div class="p-6">
        <h2 class="text-3xl font-bold text-center border-b-2 border-black pb-2 mb-4">BREAKING NEWS: <?=esc(strtoupper($groomName))?> TO WED <?=esc(strtoupper($brideName))?></h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-full h-48 object-cover grayscale"><?php endif; ?>
                <h3 class="font-bold mt-2"><?=esc($settings['groom_name']??'')?></h3>
                <p class="text-sm"><?=esc($settings['groom_child_order']??'')?></p>
                <p class="text-xs mt-2">Son of <?=esc($settings['groom_father']??'')?> and <?=esc($settings['groom_mother']??'')?></p>
            </div>
            <div>
                <?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-full h-48 object-cover grayscale"><?php endif; ?>
                <h3 class="font-bold mt-2"><?=esc($settings['bride_name']??'')?></h3>
                <p class="text-sm"><?=esc($settings['bride_child_order']??'')?></p>
                <p class="text-xs mt-2">Daughter of <?=esc($settings['bride_father']??'')?> and <?=esc($settings['bride_mother']??'')?></p>
            </div>
        </div>
        <?php if(!empty($events)): ?>
        <div class="mt-6 border-t-2 border-black pt-4">
            <h3 class="font-bold text-xl">EVENT SCHEDULE</h3>
            <?php foreach($events as $e): ?>
            <div class="mt-4 border-l-4 border-black pl-4">
                <h4 class="font-bold"><?=esc($e['title']??'')?></h4>
                <p><?=esc($e['date']??'')?> at <?=esc($e['time']??'')?></p>
                <p class="text-sm"><?=esc($e['location']??'')?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="mt-6 border-t-2 border-black pt-4">
            <h3 class="font-bold text-xl">RSVP FORM</h3>
            <form action="/rsvp" method="POST" class="mt-4 space-y-4">
                <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
                <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
                <input type="text" name="name" placeholder="YOUR NAME" value="<?=esc($guest['name']??'')?>" class="w-full p-3 border-2 border-black bg-transparent" required>
                <select name="status" class="w-full p-3 border-2 border-black bg-transparent">
                    <option value="attending">WILL ATTEND</option>
                    <option value="not_attending">CANNOT ATTEND</option>
                </select>
                <button class="w-full p-3 bg-black text-white font-bold">SUBMIT RESPONSE</button>
            </form>
        </div>
    </div>
    <footer class="border-t-4 border-black p-4 text-center text-sm">
        <p>© <?=date('Y')?> <?=esc($groomName)?> & <?=esc($brideName)?> Wedding</p>
    </footer>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
