<?php
/**
 * PARALLAX STORY - Immersive parallax scrolling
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; --text: <?= $theme['text'] ?>; }
        body { font-family: 'Montserrat', sans-serif; }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        .parallax { background-attachment: fixed; background-size: cover; background-position: center; }
    </style>
</head>
<body>
<!-- Hero Parallax -->
<section class="h-screen parallax flex items-center justify-center text-white text-center" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= esc($settings['cover_image'] ?? '') ?>');">
    <div>
        <p class="text-sm uppercase tracking-[0.5em] mb-8">The Wedding Of</p>
        <h1 class="font-display text-7xl md:text-9xl"><?= esc($groomName) ?></h1>
        <p class="text-4xl my-4">&</p>
        <h1 class="font-display text-7xl md:text-9xl"><?= esc($brideName) ?></h1>
        <p class="mt-12 text-xl tracking-wider"><?= esc($settings['main_date'] ?? '') ?></p>
    </div>
</section>

<!-- Couple Section -->
<section class="py-24 px-6 bg-[var(--bg)]">
    <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-16 text-center">
        <div>
            <?php if(!empty($settings['groom_image'])): ?><img src="<?= esc($settings['groom_image']) ?>" class="w-48 h-48 rounded-full mx-auto object-cover border-4 border-[var(--primary)]/20 mb-6"><?php endif; ?>
            <h3 class="font-display text-3xl"><?= esc($settings['groom_name'] ?? '') ?></h3>
            <p class="text-sm text-gray-500 mt-2"><?= esc($settings['groom_child_order'] ?? '') ?></p>
        </div>
        <div>
            <?php if(!empty($settings['bride_image'])): ?><img src="<?= esc($settings['bride_image']) ?>" class="w-48 h-48 rounded-full mx-auto object-cover border-4 border-[var(--primary)]/20 mb-6"><?php endif; ?>
            <h3 class="font-display text-3xl"><?= esc($settings['bride_name'] ?? '') ?></h3>
            <p class="text-sm text-gray-500 mt-2"><?= esc($settings['bride_child_order'] ?? '') ?></p>
        </div>
    </div>
</section>

<!-- Parallax Divider -->
<?php if(!empty($galleries) && count($galleries) > 0): ?>
<section class="h-96 parallax" style="background-image: url('<?= esc($galleries[0]['image_path']) ?>');"></section>
<?php endif; ?>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-24 px-6 bg-[var(--bg)] text-center">
    <h2 class="font-display text-5xl mb-16">Save The Date</h2>
    <div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-8">
        <?php foreach($events as $event): ?>
        <div class="p-8 border border-[var(--primary)]/20 rounded-lg">
            <h3 class="font-display text-2xl mb-4"><?= esc($event['title'] ?? '') ?></h3>
            <p><?= esc($event['date'] ?? '') ?></p>
            <p class="text-xl text-[var(--primary)] font-medium my-2"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm text-gray-500"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery Parallax -->
<?php if(!empty($galleries) && count($galleries) > 1): ?>
<section class="h-96 parallax" style="background-image: url('<?= esc($galleries[1]['image_path'] ?? $galleries[0]['image_path']) ?>');"></section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-24 px-6 bg-[var(--bg)]">
    <div class="max-w-md mx-auto text-center">
        <h2 class="font-display text-5xl mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Your Name" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border rounded-lg" required>
            <select name="status" class="w-full p-4 border rounded-lg">
                <option value="attending">Yes, I'll Attend</option>
                <option value="not_attending">Sorry, Can't Make It</option>
            </select>
            <input type="number" name="pax" value="1" min="1" max="5" class="w-full p-4 border rounded-lg">
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-lg">Send RSVP</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center bg-[var(--bg)]">
    <p class="font-display text-2xl"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
