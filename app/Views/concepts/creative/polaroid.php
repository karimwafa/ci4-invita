<?php
/**
 * POLAROID MEMORIES - Photo polaroid style layout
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
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;700&family=Nunito:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; }
        body { font-family: 'Nunito', sans-serif; background: #f5f5f5; }
        .font-handwriting { font-family: 'Caveat', cursive; }
        .polaroid { background: white; padding: 12px 12px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
        .tape { background: rgba(255,255,200,0.8); width: 60px; height: 20px; transform: rotate(-2deg); }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8">

<!-- Hero Polaroid -->
<section class="min-h-screen flex items-center justify-center">
    <div class="polaroid max-w-lg transform rotate-2 hover:rotate-0 transition-transform duration-300">
        <?php if(!empty($settings['cover_image'])): ?>
        <img src="<?= esc($settings['cover_image']) ?>" class="w-full aspect-[4/3] object-cover">
        <?php else: ?>
        <div class="w-full aspect-[4/3] bg-gradient-to-br from-pink-100 to-pink-200"></div>
        <?php endif; ?>
        <div class="text-center pt-4">
            <p class="font-handwriting text-5xl text-gray-700"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
            <p class="font-handwriting text-2xl text-[var(--primary)] mt-2"><?= esc($settings['main_date'] ?? '') ?></p>
        </div>
        <div class="tape absolute -top-2 left-1/2 -translate-x-1/2"></div>
    </div>
</section>

<!-- Scattered Polaroids - Couple -->
<section class="py-20 px-4">
    <div class="max-w-4xl mx-auto relative min-h-[600px]">
        <!-- Groom Polaroid -->
        <div class="polaroid absolute left-0 top-0 md:left-20 w-64 transform -rotate-6 z-10">
            <?php if(!empty($settings['groom_image'])): ?>
            <img src="<?= esc($settings['groom_image']) ?>" class="w-full aspect-square object-cover">
            <?php endif; ?>
            <p class="font-handwriting text-2xl text-center text-gray-700 pt-2"><?= esc($settings['groom_name'] ?? '') ?></p>
            <p class="font-handwriting text-sm text-center text-gray-500"><?= esc($settings['groom_child_order'] ?? '') ?></p>
        </div>
        <!-- Bride Polaroid -->
        <div class="polaroid absolute right-0 top-20 md:right-20 w-64 transform rotate-4 z-20">
            <?php if(!empty($settings['bride_image'])): ?>
            <img src="<?= esc($settings['bride_image']) ?>" class="w-full aspect-square object-cover">
            <?php endif; ?>
            <p class="font-handwriting text-2xl text-center text-gray-700 pt-2"><?= esc($settings['bride_name'] ?? '') ?></p>
            <p class="font-handwriting text-sm text-center text-gray-500"><?= esc($settings['bride_child_order'] ?? '') ?></p>
        </div>
        <!-- Heart Note -->
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-30 bg-yellow-100 p-6 shadow-lg transform rotate-3">
            <p class="font-handwriting text-3xl text-center text-pink-600">❤ Together Forever ❤</p>
        </div>
    </div>
</section>

<!-- Events as Sticky Notes -->
<?php if(!empty($events)): ?>
<section class="py-20 px-4">
    <h2 class="font-handwriting text-5xl text-center text-gray-700 mb-16">Save The Date!</h2>
    <div class="max-w-3xl mx-auto flex flex-wrap justify-center gap-8">
        <?php foreach($events as $i => $event): ?>
        <div class="w-64 bg-yellow-<?= ($i % 2 == 0) ? '100' : '200' ?> p-6 shadow-lg transform rotate-<?= ($i % 2 == 0) ? '-2' : '2' ?>">
            <div class="tape mx-auto mb-4"></div>
            <h3 class="font-handwriting text-3xl text-gray-700 text-center"><?= esc($event['title'] ?? '') ?></h3>
            <p class="text-center mt-4"><?= esc($event['date'] ?? '') ?></p>
            <p class="font-handwriting text-2xl text-[var(--primary)] text-center"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm text-center mt-2 text-gray-600"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery as Polaroid Grid -->
<?php if(!empty($galleries)): ?>
<section class="py-20 px-4 bg-gray-100">
    <h2 class="font-handwriting text-5xl text-center text-gray-700 mb-16">Our Memories</h2>
    <div class="max-w-5xl mx-auto flex flex-wrap justify-center gap-6">
        <?php foreach($galleries as $i => $gallery): ?>
        <div class="polaroid w-48 transform rotate-<?= rand(-5, 5) ?> hover:rotate-0 hover:scale-110 transition-all duration-300 cursor-pointer">
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover">
            <p class="font-handwriting text-lg text-center text-gray-500 pt-1">memory #<?= $i + 1 ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP Note -->
<section class="py-20 px-4">
    <div class="max-w-md mx-auto bg-pink-50 p-8 shadow-xl transform rotate-1">
        <div class="tape mx-auto mb-4"></div>
        <h2 class="font-handwriting text-4xl text-center text-gray-700 mb-6">Will you come?</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Your name here..." value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border-2 border-dashed border-gray-300 bg-transparent font-handwriting text-xl" required>
            <div class="flex gap-4">
                <label class="flex-1 p-4 border-2 border-dashed border-gray-300 text-center cursor-pointer hover:bg-green-50">
                    <input type="radio" name="status" value="attending" class="hidden" checked>
                    <span class="font-handwriting text-2xl">Yes! ✓</span>
                </label>
                <label class="flex-1 p-4 border-2 border-dashed border-gray-300 text-center cursor-pointer hover:bg-red-50">
                    <input type="radio" name="status" value="not_attending" class="hidden">
                    <span class="font-handwriting text-2xl">Sorry ✗</span>
                </label>
            </div>
            <button class="w-full p-4 bg-[var(--primary)] text-white font-handwriting text-2xl rounded">Send RSVP!</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center">
    <p class="font-handwriting text-4xl text-gray-600"><?= esc($groomName) ?> ♥ <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
