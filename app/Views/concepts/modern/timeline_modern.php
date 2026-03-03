<?php
/**
 * TIMELINE MODERN - Sleek timeline-based layout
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
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Karla:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; }
        body { font-family: 'Karla', sans-serif; background: var(--bg); }
        .font-display { font-family: 'Marcellus', serif; }
        .timeline-line { position: absolute; left: 50%; width: 2px; height: 100%; background: var(--primary); opacity: 0.2; transform: translateX(-50%); }
        .timeline-dot { width: 16px; height: 16px; background: var(--primary); border-radius: 50%; position: absolute; left: 50%; transform: translateX(-50%); }
    </style>
</head>
<body>
<!-- Hero -->
<section class="min-h-screen flex items-center justify-center text-center px-6 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-1/2 w-px h-full bg-[var(--primary)]"></div>
    </div>
    <div>
        <p class="text-sm uppercase tracking-[0.5em] text-[var(--primary)]">Our Wedding</p>
        <h1 class="font-display text-5xl md:text-7xl mt-6"><?= esc($groomName) ?> <span class="text-[var(--primary)]">&</span> <?= esc($brideName) ?></h1>
        <p class="mt-8 text-lg"><?= esc($settings['main_date'] ?? '') ?></p>
    </div>
</section>

<!-- Timeline -->
<section class="py-20 px-6 relative">
    <div class="max-w-4xl mx-auto relative">
        <div class="timeline-line"></div>
        
        <!-- Groom -->
        <div class="flex items-center mb-20">
            <div class="w-1/2 pr-12 text-right">
                <h3 class="font-display text-2xl"><?= esc($settings['groom_name'] ?? '') ?></h3>
                <p class="text-sm text-[var(--primary)] mt-1"><?= esc($settings['groom_child_order'] ?? '') ?></p>
                <p class="text-sm text-gray-500 mt-2">Putra <?= esc($settings['groom_father'] ?? '') ?> & <?= esc($settings['groom_mother'] ?? '') ?></p>
            </div>
            <div class="timeline-dot z-10"></div>
            <div class="w-1/2 pl-12">
                <?php if(!empty($settings['groom_image'])): ?>
                <img src="<?= esc($settings['groom_image']) ?>" class="w-32 h-32 rounded-full object-cover">
                <?php endif; ?>
            </div>
        </div>

        <!-- Bride -->
        <div class="flex items-center mb-20">
            <div class="w-1/2 pr-12 text-right">
                <?php if(!empty($settings['bride_image'])): ?>
                <img src="<?= esc($settings['bride_image']) ?>" class="w-32 h-32 rounded-full object-cover ml-auto">
                <?php endif; ?>
            </div>
            <div class="timeline-dot z-10"></div>
            <div class="w-1/2 pl-12">
                <h3 class="font-display text-2xl"><?= esc($settings['bride_name'] ?? '') ?></h3>
                <p class="text-sm text-[var(--primary)] mt-1"><?= esc($settings['bride_child_order'] ?? '') ?></p>
                <p class="text-sm text-gray-500 mt-2">Putri <?= esc($settings['bride_father'] ?? '') ?> & <?= esc($settings['bride_mother'] ?? '') ?></p>
            </div>
        </div>

        <!-- Events -->
        <?php if(!empty($events)): foreach($events as $i => $event): ?>
        <div class="flex items-center mb-20">
            <?php if($i % 2 == 0): ?>
            <div class="w-1/2 pr-12 text-right">
                <h3 class="font-display text-xl text-[var(--primary)]"><?= esc($event['title'] ?? '') ?></h3>
                <p class="mt-2"><?= esc($event['date'] ?? '') ?></p>
                <p class="text-lg font-medium"><?= esc($event['time'] ?? '') ?></p>
                <p class="text-sm text-gray-500 mt-2"><?= esc($event['location'] ?? '') ?></p>
            </div>
            <div class="timeline-dot z-10"></div>
            <div class="w-1/2 pl-12"></div>
            <?php else: ?>
            <div class="w-1/2 pr-12"></div>
            <div class="timeline-dot z-10"></div>
            <div class="w-1/2 pl-12">
                <h3 class="font-display text-xl text-[var(--primary)]"><?= esc($event['title'] ?? '') ?></h3>
                <p class="mt-2"><?= esc($event['date'] ?? '') ?></p>
                <p class="text-lg font-medium"><?= esc($event['time'] ?? '') ?></p>
                <p class="text-sm text-gray-500 mt-2"><?= esc($event['location'] ?? '') ?></p>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; endif; ?>
    </div>
</section>

<!-- Gallery -->
<?php if(!empty($galleries)): ?>
<section class="py-20 px-6 bg-[var(--primary)]/5">
    <h2 class="font-display text-4xl text-center mb-12">Galeri</h2>
    <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach($galleries as $gallery): ?>
        <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover rounded-lg">
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-20 px-6">
    <div class="max-w-md mx-auto text-center">
        <h2 class="font-display text-4xl mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Nama" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border-2 border-[var(--primary)]/20 rounded-lg" required>
            <select name="status" class="w-full p-4 border-2 border-[var(--primary)]/20 rounded-lg">
                <option value="attending">Hadir</option>
                <option value="not_attending">Tidak Hadir</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-lg">Kirim RSVP</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center">
    <p class="font-display text-xl"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
