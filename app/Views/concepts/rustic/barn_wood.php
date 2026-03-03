<?php
/**
 * RUSTIC BARN - Wood texture backgrounds
 */
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'terracotta');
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
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&family=Josefin+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --wood: #8B4513; --cream: #fdf8f0; }
        body { font-family: 'Josefin Sans', sans-serif; background: var(--cream); }
        .font-rustic { font-family: 'Amatic SC', cursive; }
        .wood-bg { background: linear-gradient(rgba(139,69,19,0.1), rgba(139,69,19,0.1)), repeating-linear-gradient(90deg, #f5e6d3 0px, #f5e6d3 20px, #ede0cc 20px, #ede0cc 40px); }
        .kraft-paper { background: #d4c4a8; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='4' height='4' viewBox='0 0 4 4'%3E%3Cpath fill='%23b0a182' fill-opacity='0.2' d='M1 3h1v1H1V3zm2-2h1v1H3V1z'%3E%3C/path%3E%3C/svg%3E"); }
        .string-lights { background: repeating-linear-gradient(90deg, transparent, transparent 30px, #ffd700 32px, transparent 34px); height: 3px; }
    </style>
</head>
<body>
<!-- String Lights -->
<div class="string-lights w-full fixed top-0 z-50"></div>

<!-- Hero -->
<section class="min-h-screen flex items-center justify-center text-center p-8 wood-bg">
    <div class="kraft-paper p-12 md:p-16 rounded shadow-2xl max-w-xl border-4 border-[var(--wood)]/20">
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--wood)]">You're Invited To</p>
        <p class="font-rustic text-2xl mt-4">The Wedding Celebration of</p>
        <h1 class="font-rustic text-7xl md:text-8xl text-[var(--wood)] mt-4"><?= esc($groomName) ?></h1>
        <p class="font-rustic text-4xl text-[var(--primary)] my-2">&</p>
        <h1 class="font-rustic text-7xl md:text-8xl text-[var(--wood)]"><?= esc($brideName) ?></h1>
        <div class="flex items-center justify-center gap-4 my-8">
            <div class="w-12 h-px bg-[var(--wood)]"></div>
            <span class="text-[var(--wood)]">✦</span>
            <div class="w-12 h-px bg-[var(--wood)]"></div>
        </div>
        <p class="font-rustic text-3xl"><?= esc($settings['main_date'] ?? '') ?></p>
        <?php if(!empty($guest)): ?>
        <p class="mt-8 text-sm">Dear <?= esc($guest['name']) ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Couple -->
<section class="py-20 px-6 bg-[var(--cream)]">
    <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 text-center">
        <div class="kraft-paper p-8 rounded shadow-lg">
            <?php if(!empty($settings['groom_image'])): ?>
            <img src="<?= esc($settings['groom_image']) ?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-white shadow-lg">
            <?php endif; ?>
            <h3 class="font-rustic text-4xl text-[var(--wood)] mt-6"><?= esc($settings['groom_name'] ?? '') ?></h3>
            <p class="text-sm mt-2"><?= esc($settings['groom_child_order'] ?? '') ?></p>
            <p class="text-sm mt-4">Son of<br><?= esc($settings['groom_father'] ?? '') ?> & <?= esc($settings['groom_mother'] ?? '') ?></p>
        </div>
        <div class="kraft-paper p-8 rounded shadow-lg">
            <?php if(!empty($settings['bride_image'])): ?>
            <img src="<?= esc($settings['bride_image']) ?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-white shadow-lg">
            <?php endif; ?>
            <h3 class="font-rustic text-4xl text-[var(--wood)] mt-6"><?= esc($settings['bride_name'] ?? '') ?></h3>
            <p class="text-sm mt-2"><?= esc($settings['bride_child_order'] ?? '') ?></p>
            <p class="text-sm mt-4">Daughter of<br><?= esc($settings['bride_father'] ?? '') ?> & <?= esc($settings['bride_mother'] ?? '') ?></p>
        </div>
    </div>
</section>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-20 px-6 wood-bg">
    <h2 class="font-rustic text-6xl text-center text-[var(--wood)] mb-16">Event Details</h2>
    <div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-8">
        <?php foreach($events as $event): ?>
        <div class="kraft-paper p-8 rounded shadow-lg text-center">
            <h3 class="font-rustic text-3xl text-[var(--wood)]"><?= esc($event['title'] ?? '') ?></h3>
            <div class="my-4 flex items-center justify-center">
                <span class="text-[var(--wood)]">⌘</span>
            </div>
            <p class="text-lg"><?= esc($event['date'] ?? '') ?></p>
            <p class="font-rustic text-4xl text-[var(--primary)] my-2"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery -->
<?php if(!empty($galleries)): ?>
<section class="py-20 px-6 bg-[var(--cream)]">
    <h2 class="font-rustic text-6xl text-center text-[var(--wood)] mb-16">Our Gallery</h2>
    <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-4">
        <?php foreach($galleries as $gallery): ?>
        <div class="kraft-paper p-2 rounded shadow-lg rotate-<?= rand(-2, 2) ?>">
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover">
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-20 px-6 wood-bg">
    <div class="max-w-md mx-auto kraft-paper p-12 rounded shadow-2xl text-center">
        <h2 class="font-rustic text-5xl text-[var(--wood)] mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Your Name" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 bg-white/50 border-2 border-[var(--wood)]/30 rounded" required>
            <select name="status" class="w-full p-4 bg-white/50 border-2 border-[var(--wood)]/30 rounded">
                <option value="attending">Yes, I'll be there!</option>
                <option value="not_attending">Sorry, can't make it</option>
            </select>
            <button class="w-full p-4 bg-[var(--wood)] text-white rounded font-rustic text-2xl">Send RSVP</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center bg-[var(--cream)]">
    <p class="font-rustic text-4xl text-[var(--wood)]"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
