<?php
/**
 * SPLIT SCREEN - Elegant horizontal split layout
 */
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; }
        body { font-family: 'Lato', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>
<!-- Split Hero -->
<section class="min-h-screen flex flex-col md:flex-row">
    <!-- Left - Image -->
    <div class="w-full md:w-1/2 min-h-[50vh] md:min-h-screen relative">
        <?php if(!empty($settings['cover_image'])): ?>
        <img src="<?= esc($settings['cover_image']) ?>" class="w-full h-full object-cover">
        <?php else: ?>
        <div class="w-full h-full bg-gradient-to-br from-[var(--primary)] to-[var(--primary)]/50"></div>
        <?php endif; ?>
    </div>
    <!-- Right - Content -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-12 bg-[var(--bg)]">
        <div class="text-center">
            <p class="text-sm uppercase tracking-[0.4em] text-[var(--primary)] mb-8">We're Getting Married</p>
            <h1 class="font-display text-5xl md:text-6xl mb-4"><?= esc($groomName) ?></h1>
            <p class="font-display text-3xl text-[var(--primary)]">&</p>
            <h1 class="font-display text-5xl md:text-6xl mt-4"><?= esc($brideName) ?></h1>
            <div class="w-16 h-px bg-[var(--primary)] mx-auto my-8"></div>
            <p class="text-lg"><?= esc($settings['main_date'] ?? '') ?></p>
            <?php if(!empty($guest)): ?>
            <p class="mt-8 text-sm text-gray-500">Dear <?= esc($guest['name']) ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Couple Split -->
<section class="flex flex-col md:flex-row">
    <div class="w-full md:w-1/2 bg-[var(--primary)] text-white p-12 md:p-16 text-center">
        <?php if(!empty($settings['groom_image'])): ?>
        <img src="<?= esc($settings['groom_image']) ?>" class="w-40 h-40 rounded-full mx-auto object-cover mb-6 border-4 border-white/30">
        <?php endif; ?>
        <h3 class="font-display text-3xl"><?= esc($settings['groom_name'] ?? '') ?></h3>
        <p class="mt-2 text-white/70"><?= esc($settings['groom_child_order'] ?? '') ?></p>
        <p class="mt-4 text-sm">Putra dari Bapak <?= esc($settings['groom_father'] ?? '') ?><br>& Ibu <?= esc($settings['groom_mother'] ?? '') ?></p>
    </div>
    <div class="w-full md:w-1/2 bg-[var(--bg)] p-12 md:p-16 text-center">
        <?php if(!empty($settings['bride_image'])): ?>
        <img src="<?= esc($settings['bride_image']) ?>" class="w-40 h-40 rounded-full mx-auto object-cover mb-6 border-4 border-[var(--primary)]/30">
        <?php endif; ?>
        <h3 class="font-display text-3xl"><?= esc($settings['bride_name'] ?? '') ?></h3>
        <p class="mt-2 text-gray-500"><?= esc($settings['bride_child_order'] ?? '') ?></p>
        <p class="mt-4 text-sm">Putri dari Bapak <?= esc($settings['bride_father'] ?? '') ?><br>& Ibu <?= esc($settings['bride_mother'] ?? '') ?></p>
    </div>
</section>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-24 px-6 text-center">
    <h2 class="font-display text-4xl mb-16">Save The Date</h2>
    <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8">
        <?php foreach($events as $event): ?>
        <div class="border border-[var(--primary)]/20 p-8">
            <h3 class="font-display text-2xl text-[var(--primary)] mb-4"><?= esc($event['title'] ?? '') ?></h3>
            <p class="text-lg mb-2"><?= esc($event['date'] ?? '') ?></p>
            <p class="text-xl font-semibold text-[var(--primary)]"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm text-gray-500 mt-4"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery & RSVP Split -->
<section class="flex flex-col md:flex-row min-h-screen">
    <?php if(!empty($galleries)): ?>
    <div class="w-full md:w-1/2 grid grid-cols-2 gap-1">
        <?php foreach(array_slice($galleries, 0, 4) as $gallery): ?>
        <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover">
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="w-full md:w-1/2 flex items-center justify-center p-12 bg-[var(--primary)] text-white">
        <div class="w-full max-w-md">
            <h2 class="font-display text-4xl mb-8 text-center">RSVP</h2>
            <form action="/rsvp" method="POST" class="space-y-4">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                <input type="text" name="name" placeholder="Your Name" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 bg-white/10 border border-white/30 text-white placeholder-white/50" required>
                <select name="status" class="w-full p-4 bg-white/10 border border-white/30 text-white">
                    <option value="attending" class="text-black">Yes, I'll be there</option>
                    <option value="not_attending" class="text-black">Sorry, can't make it</option>
                </select>
                <button class="w-full p-4 bg-white text-[var(--primary)] font-semibold">Send RSVP</button>
            </form>
        </div>
    </div>
</section>

<footer class="py-8 text-center text-sm text-gray-500">
    <p class="font-display text-xl"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
