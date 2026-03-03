<?php
/**
 * GEOMETRIC - Bold geometric shapes and angular layouts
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
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; --text: <?= $theme['text'] ?>; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); }
        .font-display { font-family: 'Bebas Neue', sans-serif; }
        .clip-diagonal { clip-path: polygon(0 0, 100% 10%, 100% 100%, 0 90%); }
        .clip-hex { clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%); }
    </style>
</head>
<body>
<!-- Hero with Geometric Shapes -->
<section class="min-h-screen relative overflow-hidden flex items-center justify-center">
    <div class="absolute top-0 left-0 w-64 h-64 bg-[var(--primary)] opacity-10 rotate-45 -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-[var(--primary)] opacity-10 rotate-12 translate-x-1/3 translate-y-1/3"></div>
    <div class="absolute top-1/4 right-1/4 w-32 h-32 border-4 border-[var(--primary)] opacity-20 rotate-45"></div>
    
    <div class="relative z-10 text-center px-6">
        <div class="inline-block border-4 border-[var(--primary)] p-12 md:p-16">
            <p class="font-display text-xl tracking-[0.5em] mb-4">THE WEDDING OF</p>
            <h1 class="font-display text-7xl md:text-9xl leading-none"><?= esc($groomName) ?></h1>
            <div class="w-24 h-1 bg-[var(--primary)] mx-auto my-6"></div>
            <h1 class="font-display text-7xl md:text-9xl leading-none"><?= esc($brideName) ?></h1>
            <p class="mt-8 font-display text-2xl tracking-wider"><?= esc($settings['main_date'] ?? '') ?></p>
        </div>
    </div>
</section>

<!-- Couple with Hex Frames -->
<section class="py-24 px-6">
    <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-16">
        <div class="text-center">
            <div class="w-48 h-48 mx-auto mb-8 clip-hex bg-[var(--primary)] p-1">
                <?php if(!empty($settings['groom_image'])): ?>
                <img src="<?= esc($settings['groom_image']) ?>" class="w-full h-full object-cover clip-hex">
                <?php else: ?>
                <div class="w-full h-full bg-gray-200 clip-hex"></div>
                <?php endif; ?>
            </div>
            <h3 class="font-display text-4xl"><?= esc($settings['groom_name'] ?? '') ?></h3>
            <p class="text-sm mt-2 opacity-70"><?= esc($settings['groom_child_order'] ?? '') ?></p>
        </div>
        <div class="text-center">
            <div class="w-48 h-48 mx-auto mb-8 clip-hex bg-[var(--primary)] p-1">
                <?php if(!empty($settings['bride_image'])): ?>
                <img src="<?= esc($settings['bride_image']) ?>" class="w-full h-full object-cover clip-hex">
                <?php else: ?>
                <div class="w-full h-full bg-gray-200 clip-hex"></div>
                <?php endif; ?>
            </div>
            <h3 class="font-display text-4xl"><?= esc($settings['bride_name'] ?? '') ?></h3>
            <p class="text-sm mt-2 opacity-70"><?= esc($settings['bride_child_order'] ?? '') ?></p>
        </div>
    </div>
</section>

<!-- Events with Angular Design -->
<?php if(!empty($events)): ?>
<section class="clip-diagonal bg-[var(--primary)] text-white py-32 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="font-display text-5xl mb-16">ACARA</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <?php foreach($events as $event): ?>
            <div class="bg-white/10 backdrop-blur p-8">
                <h3 class="font-display text-3xl mb-4"><?= esc($event['title'] ?? '') ?></h3>
                <p class="text-lg"><?= esc($event['date'] ?? '') ?></p>
                <p class="text-2xl font-bold my-2"><?= esc($event['time'] ?? '') ?></p>
                <p class="text-sm opacity-80"><?= esc($event['location'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Gallery Grid -->
<?php if(!empty($galleries)): ?>
<section class="py-24 px-6">
    <h2 class="font-display text-5xl text-center mb-16">GALERI</h2>
    <div class="max-w-6xl mx-auto grid grid-cols-3 md:grid-cols-4 gap-2">
        <?php foreach($galleries as $i => $gallery): ?>
        <div class="<?= $i % 5 == 0 ? 'col-span-2 row-span-2' : '' ?>">
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full h-full object-cover">
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-24 px-6 bg-gray-100">
    <div class="max-w-md mx-auto">
        <h2 class="font-display text-5xl text-center mb-12">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="NAMA LENGKAP" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border-2 border-[var(--primary)] bg-transparent uppercase tracking-wider" required>
            <select name="status" class="w-full p-4 border-2 border-[var(--primary)] bg-transparent">
                <option value="attending">HADIR</option>
                <option value="not_attending">TIDAK HADIR</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white font-display text-xl tracking-wider">KIRIM</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center font-display text-2xl"><?= esc($groomName) ?> ♦ <?= esc($brideName) ?></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
