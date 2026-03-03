<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'lavender');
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
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Lato',sans-serif;background:linear-gradient(135deg,#e8d5f0 0%,#f8e8ff 50%,#e0d8f8 100%)}.font-display{font-family:'Pinyon Script',cursive}.lavender-frame{border:3px solid var(--primary);background:rgba(255,255,255,0.85);backdrop-filter:blur(10px)}</style>
</head>
<body class="min-h-screen p-4 md:p-8">
<div class="max-w-xl mx-auto">
    <div class="lavender-frame p-8 md:p-12 text-center rounded-lg">
        <p class="text-sm uppercase tracking-[0.3em]" style="color:#9b8bb8">💜 Wedding Invitation 💜</p>
        <h1 class="font-display text-6xl mt-8" style="color:#6b5b7a"><?=esc($groomName)?></h1>
        <p class="font-display text-4xl my-4" style="color:#9b8bb8">&</p>
        <h1 class="font-display text-6xl" style="color:#6b5b7a"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
    <div class="grid md:grid-cols-2 gap-6 mt-6">
        <div class="lavender-frame p-6 rounded-lg text-center"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-28 h-28 rounded-full mx-auto object-cover border-4 border-[#9b8bb8]/30"><?php endif; ?><h3 class="font-display text-3xl mt-4" style="color:#6b5b7a"><?=esc($settings['groom_name']??'')?></h3></div>
        <div class="lavender-frame p-6 rounded-lg text-center"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-28 h-28 rounded-full mx-auto object-cover border-4 border-[#9b8bb8]/30"><?php endif; ?><h3 class="font-display text-3xl mt-4" style="color:#6b5b7a"><?=esc($settings['bride_name']??'')?></h3></div>
    </div>
    <?php if(!empty($events)): ?>
    <div class="lavender-frame p-8 mt-6 rounded-lg">
        <h2 class="font-display text-4xl text-center mb-8" style="color:#6b5b7a">Events</h2>
        <?php foreach($events as $e): ?>
        <div class="text-center mb-6 pb-6 border-b border-[#9b8bb8]/20 last:border-0"><h3 class="font-display text-2xl" style="color:#9b8bb8"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?></p><p class="text-xl font-medium" style="color:#6b5b7a"><?=esc($e['time']??'')?></p><p class="text-sm"><?=esc($e['location']??'')?></p></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="lavender-frame p-8 mt-6 rounded-lg">
        <h2 class="font-display text-4xl text-center mb-8" style="color:#6b5b7a">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[#9b8bb8]/30 rounded-lg bg-transparent" required>
            <select name="status" class="w-full p-4 border border-[#9b8bb8]/30 rounded-lg bg-transparent"><option value="attending">Yes 💜</option><option value="not_attending">No</option></select>
            <button class="w-full p-4 text-white rounded-lg" style="background:#9b8bb8">Send</button>
        </form>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
