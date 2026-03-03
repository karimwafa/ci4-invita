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
    <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--brown:#5d4037}body{font-family:'Lato',sans-serif;background:linear-gradient(135deg,#d4a574 0%,#8b6914 100%);min-height:100vh}.font-display{font-family:'Berkshire Swash',cursive}.wine-cork{background:#f5e6d3;border-radius:8px}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-2xl mx-auto">
    <div class="wine-cork p-8 md:p-12 text-center">
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--brown)]">🍷 Love is best shared like fine wine 🍷</p>
        <h1 class="font-display text-5xl mt-8 text-[var(--brown)]"><?=esc($groomName)?></h1>
        <p class="text-2xl my-4 text-[var(--brown)]">&</p>
        <h1 class="font-display text-5xl text-[var(--brown)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
    <div class="grid md:grid-cols-2 gap-6 mt-6">
        <div class="wine-cork p-6 text-center"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-[var(--brown)]"><?php endif; ?><h3 class="font-display text-2xl mt-4 text-[var(--brown)]"><?=esc($settings['groom_name']??'')?></h3></div>
        <div class="wine-cork p-6 text-center"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-[var(--brown)]"><?php endif; ?><h3 class="font-display text-2xl mt-4 text-[var(--brown)]"><?=esc($settings['bride_name']??'')?></h3></div>
    </div>
    <?php if(!empty($events)): ?>
    <div class="wine-cork p-8 mt-6 text-center">
        <h2 class="font-display text-3xl text-[var(--brown)] mb-8">🍇 Celebrations 🍇</h2>
        <?php foreach($events as $e): ?>
        <div class="p-6 border-b border-[var(--brown)]/20 last:border-0"><h3 class="font-display text-xl text-[var(--brown)]"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm"><?=esc($e['location']??'')?></p></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="wine-cork p-8 mt-6">
        <h2 class="font-display text-3xl text-center text-[var(--brown)] mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="max-w-sm mx-auto space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[var(--brown)]/30 rounded bg-transparent" required>
            <select name="status" class="w-full p-4 border border-[var(--brown)]/30 rounded bg-transparent"><option value="attending">Cheers! I'll be there</option><option value="not_attending">Sorry, can't make it</option></select>
            <button class="w-full p-4 bg-[var(--brown)] text-white rounded">Send 🍷</button>
        </form>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
