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
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;600&family=Nunito:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Nunito',sans-serif;background:#faf7ff}.font-display{font-family:'Dancing Script',cursive}.book-page{background:#fff;box-shadow:0 0 20px rgba(0,0,0,0.1);border-left:3px solid #ddd}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-2xl mx-auto">
    <div class="book-page p-8 md:p-12 text-center">
        <p class="text-lg text-[var(--primary)]">Once upon a time...</p>
        <h1 class="font-display text-5xl md:text-6xl mt-6 text-[var(--primary)]"><?=esc($groomName)?></h1>
        <p class="font-display text-3xl my-4">met</p>
        <h1 class="font-display text-5xl md:text-6xl text-[var(--primary)]"><?=esc($brideName)?></h1>
        <p class="mt-8 text-lg italic">And they decided to live happily ever after...</p>
        <p class="mt-4 font-bold"><?=esc($settings['main_date']??'')?></p>
        <div class="mt-8 text-4xl">👑 💍 👑</div>
    </div>
    <div class="book-page p-8 mt-4">
        <h2 class="font-display text-3xl text-center text-[var(--primary)] mb-8">The Royal Couple</h2>
        <div class="grid md:grid-cols-2 gap-8 text-center">
            <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-[var(--primary)]/30"><?php endif; ?><h3 class="font-display text-2xl mt-4"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm italic"><?=esc($settings['groom_child_order']??'')?></p></div>
            <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-[var(--primary)]/30"><?php endif; ?><h3 class="font-display text-2xl mt-4"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm italic"><?=esc($settings['bride_child_order']??'')?></p></div>
        </div>
    </div>
    <?php if(!empty($events)): ?>
    <div class="book-page p-8 mt-4">
        <h2 class="font-display text-3xl text-center text-[var(--primary)] mb-8">The Royal Events</h2>
        <?php foreach($events as $e): ?>
        <div class="text-center mb-6 p-6 bg-[var(--primary)]/5 rounded-lg">
            <h3 class="font-display text-xl"><?=esc($e['title']??'')?></h3>
            <p class="mt-2"><?=esc($e['date']??'')?></p>
            <p class="text-xl text-[var(--primary)] font-bold"><?=esc($e['time']??'')?></p>
            <p class="text-sm mt-2"><?=esc($e['location']??'')?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="book-page p-8 mt-4">
        <h2 class="font-display text-3xl text-center text-[var(--primary)] mb-8">Will You Join Our Story?</h2>
        <form action="/rsvp" method="POST" class="max-w-sm mx-auto space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="Your Name, Dear Guest" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--primary)]/30 rounded-lg" required>
            <select name="status" class="w-full p-4 border-2 border-[var(--primary)]/30 rounded-lg">
                <option value="attending">🏰 Yes, I shall attend!</option>
                <option value="not_attending">😢 Alas, I cannot make it</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-lg font-bold">Send My Reply ✨</button>
        </form>
    </div>
    <div class="book-page p-8 mt-4 text-center">
        <p class="font-display text-2xl text-[var(--primary)]">The End... or just The Beginning? 💕</p>
        <p class="mt-4 italic"><?=esc($groomName)?> & <?=esc($brideName)?></p>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
