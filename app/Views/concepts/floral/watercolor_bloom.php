<?php
/**
 * WATERCOLOR BLOOM - Soft watercolor flower corners
 */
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
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Quicksand:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; }
        body { font-family: 'Quicksand', sans-serif; background: var(--bg); }
        .font-display { font-family: 'Italiana', serif; }
        .watercolor-top { background: linear-gradient(135deg, rgba(251,207,232,0.4) 0%, transparent 50%); }
        .watercolor-bottom { background: linear-gradient(-45deg, rgba(251,207,232,0.4) 0%, transparent 50%); }
        .watercolor-blob { 
            background: radial-gradient(ellipse at center, <?= $theme['primary'] ?>20 0%, transparent 70%);
            filter: blur(40px);
        }
    </style>
</head>
<body class="relative overflow-x-hidden">

<!-- Watercolor Decorations -->
<div class="fixed top-0 left-0 w-96 h-96 watercolor-blob pointer-events-none"></div>
<div class="fixed bottom-0 right-0 w-96 h-96 watercolor-blob pointer-events-none"></div>
<div class="fixed top-1/3 right-0 w-64 h-64 watercolor-blob opacity-50 pointer-events-none"></div>

<!-- Hero -->
<section class="min-h-screen flex items-center justify-center text-center px-6 relative">
    <div class="max-w-xl">
        <p class="text-sm uppercase tracking-[0.4em] text-[var(--primary)] mb-8">Together with their families</p>
        <h1 class="font-display text-6xl md:text-7xl mb-4"><?= esc($groomName) ?></h1>
        <div class="flex items-center justify-center gap-4 my-6">
            <div class="w-16 h-px bg-[var(--primary)]/30"></div>
            <span class="text-[var(--primary)] text-2xl">♥</span>
            <div class="w-16 h-px bg-[var(--primary)]/30"></div>
        </div>
        <h1 class="font-display text-6xl md:text-7xl"><?= esc($brideName) ?></h1>
        <p class="mt-12 text-lg tracking-wide"><?= esc($settings['main_date'] ?? '') ?></p>
        <?php if(!empty($guest)): ?>
        <div class="mt-12 p-6 border border-[var(--primary)]/20 rounded-2xl bg-white/50 backdrop-blur">
            <p class="text-sm text-gray-500">You are cordially invited</p>
            <p class="font-display text-xl mt-2"><?= esc($guest['name']) ?></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Couple -->
<section class="py-24 px-6">
    <div class="max-w-4xl mx-auto">
        <h2 class="font-display text-4xl text-center mb-16">The Happy Couple</h2>
        <div class="grid md:grid-cols-2 gap-16">
            <div class="text-center">
                <div class="relative inline-block">
                    <?php if(!empty($settings['groom_image'])): ?>
                    <img src="<?= esc($settings['groom_image']) ?>" class="w-56 h-56 rounded-full object-cover mx-auto border-4 border-white shadow-xl">
                    <?php endif; ?>
                    <div class="absolute -inset-4 border-2 border-dashed border-[var(--primary)]/30 rounded-full"></div>
                </div>
                <h3 class="font-display text-3xl mt-8"><?= esc($settings['groom_name'] ?? '') ?></h3>
                <p class="text-[var(--primary)] text-sm mt-2"><?= esc($settings['groom_child_order'] ?? '') ?></p>
                <p class="text-sm mt-4 text-gray-600">Putra dari<br>Bapak <?= esc($settings['groom_father'] ?? '') ?> & Ibu <?= esc($settings['groom_mother'] ?? '') ?></p>
            </div>
            <div class="text-center">
                <div class="relative inline-block">
                    <?php if(!empty($settings['bride_image'])): ?>
                    <img src="<?= esc($settings['bride_image']) ?>" class="w-56 h-56 rounded-full object-cover mx-auto border-4 border-white shadow-xl">
                    <?php endif; ?>
                    <div class="absolute -inset-4 border-2 border-dashed border-[var(--primary)]/30 rounded-full"></div>
                </div>
                <h3 class="font-display text-3xl mt-8"><?= esc($settings['bride_name'] ?? '') ?></h3>
                <p class="text-[var(--primary)] text-sm mt-2"><?= esc($settings['bride_child_order'] ?? '') ?></p>
                <p class="text-sm mt-4 text-gray-600">Putri dari<br>Bapak <?= esc($settings['bride_father'] ?? '') ?> & Ibu <?= esc($settings['bride_mother'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-24 px-6">
    <h2 class="font-display text-4xl text-center mb-16">Wedding Events</h2>
    <div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-8">
        <?php foreach($events as $event): ?>
        <div class="p-8 bg-white rounded-2xl shadow-lg border border-[var(--primary)]/10 text-center">
            <div class="w-16 h-16 bg-[var(--primary)]/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-[var(--primary)] text-2xl">✿</span>
            </div>
            <h3 class="font-display text-2xl"><?= esc($event['title'] ?? '') ?></h3>
            <p class="text-lg mt-4"><?= esc($event['date'] ?? '') ?></p>
            <p class="text-xl font-medium text-[var(--primary)] my-2"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm text-gray-500"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery -->
<?php if(!empty($galleries)): ?>
<section class="py-24 px-6 bg-white/50">
    <h2 class="font-display text-4xl text-center mb-16">Our Moments</h2>
    <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-4">
        <?php foreach($galleries as $gallery): ?>
        <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover rounded-2xl shadow-lg">
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-24 px-6">
    <div class="max-w-md mx-auto text-center">
        <h2 class="font-display text-4xl mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4 p-8 bg-white rounded-2xl shadow-xl">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Your Name" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 rounded-xl border border-[var(--primary)]/20 focus:border-[var(--primary)] outline-none" required>
            <select name="status" class="w-full p-4 rounded-xl border border-[var(--primary)]/20">
                <option value="attending">Happily Accept ♥</option>
                <option value="not_attending">Regretfully Decline</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-xl font-medium">Send RSVP</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center">
    <p class="font-display text-2xl text-[var(--primary)]"><?= esc($groomName) ?> ♥ <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
