<?php
/**
 * ASYMMETRIC - Creative offset grid layout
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
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); }
        .font-display { font-family: 'DM Serif Display', serif; }
    </style>
</head>
<body>
<!-- Hero Asymmetric -->
<section class="min-h-screen grid grid-cols-12 gap-4 p-4">
    <div class="col-span-12 md:col-span-7 flex items-center justify-center">
        <div class="p-8 md:p-16">
            <p class="text-sm uppercase tracking-[0.4em] text-[var(--primary)]">Wedding Invitation</p>
            <h1 class="font-display text-6xl md:text-8xl mt-4"><?= esc($groomName) ?></h1>
            <h1 class="font-display text-6xl md:text-8xl text-[var(--primary)]"><?= esc($brideName) ?></h1>
            <p class="mt-8 text-lg"><?= esc($settings['main_date'] ?? '') ?></p>
        </div>
    </div>
    <div class="col-span-12 md:col-span-5 md:mt-24">
        <?php if(!empty($settings['cover_image'])): ?>
        <img src="<?= esc($settings['cover_image']) ?>" class="w-full h-96 md:h-[80vh] object-cover">
        <?php endif; ?>
    </div>
</section>

<!-- Couple Asymmetric -->
<section class="py-20 px-4">
    <div class="max-w-6xl mx-auto grid grid-cols-12 gap-8">
        <div class="col-span-12 md:col-span-5 md:col-start-2">
            <?php if(!empty($settings['groom_image'])): ?>
            <img src="<?= esc($settings['groom_image']) ?>" class="w-full aspect-[3/4] object-cover">
            <?php endif; ?>
            <div class="mt-6">
                <h3 class="font-display text-3xl"><?= esc($settings['groom_name'] ?? '') ?></h3>
                <p class="text-sm text-gray-500 mt-2"><?= esc($settings['groom_child_order'] ?? '') ?></p>
            </div>
        </div>
        <div class="col-span-12 md:col-span-5 md:mt-32">
            <?php if(!empty($settings['bride_image'])): ?>
            <img src="<?= esc($settings['bride_image']) ?>" class="w-full aspect-[3/4] object-cover">
            <?php endif; ?>
            <div class="mt-6">
                <h3 class="font-display text-3xl"><?= esc($settings['bride_name'] ?? '') ?></h3>
                <p class="text-sm text-gray-500 mt-2"><?= esc($settings['bride_child_order'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-20 px-4 bg-[var(--primary)] text-white">
    <div class="max-w-4xl mx-auto">
        <h2 class="font-display text-5xl mb-16">Events</h2>
        <?php foreach($events as $i => $event): ?>
        <div class="grid grid-cols-12 gap-4 mb-12 <?= $i % 2 == 0 ? '' : 'text-right' ?>">
            <div class="col-span-12 md:col-span-6 <?= $i % 2 == 0 ? '' : 'md:col-start-7' ?>">
                <h3 class="font-display text-2xl"><?= esc($event['title'] ?? '') ?></h3>
                <p class="text-lg mt-2"><?= esc($event['date'] ?? '') ?> | <?= esc($event['time'] ?? '') ?></p>
                <p class="text-sm opacity-80 mt-2"><?= esc($event['location'] ?? '') ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery Asymmetric -->
<?php if(!empty($galleries)): ?>
<section class="py-20 px-4">
    <h2 class="font-display text-5xl mb-16 max-w-4xl mx-auto">Gallery</h2>
    <div class="max-w-6xl mx-auto grid grid-cols-12 gap-4">
        <?php foreach(array_slice($galleries, 0, 5) as $i => $gallery): 
            $spans = ['col-span-8', 'col-span-4', 'col-span-5', 'col-span-7', 'col-span-12'];
        ?>
        <div class="<?= $spans[$i % 5] ?>">
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full h-64 object-cover">
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-20 px-4">
    <div class="max-w-md mx-auto">
        <h2 class="font-display text-5xl mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Name" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border-b-2 border-[var(--primary)] bg-transparent focus:outline-none" required>
            <select name="status" class="w-full p-4 border-b-2 border-[var(--primary)] bg-transparent">
                <option value="attending">Attending</option>
                <option value="not_attending">Not Attending</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white mt-8">Submit</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center"><p class="font-display text-xl"><?= esc($groomName) ?> & <?= esc($brideName) ?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
