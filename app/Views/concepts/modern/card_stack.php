<?php
/**
 * CARD STACK - Stacked card sections with depth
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
    <link href="https://fonts.googleapis.com/css2?family=Prata&family=Work+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; }
        body { font-family: 'Work Sans', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .font-display { font-family: 'Prata', serif; }
        .card { background: white; border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
    </style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-lg mx-auto space-y-6">
    <!-- Hero Card -->
    <div class="card p-8 text-center">
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--primary)]">Wedding Invitation</p>
        <h1 class="font-display text-4xl mt-6"><?= esc($groomName) ?></h1>
        <p class="text-2xl text-[var(--primary)] my-2">&</p>
        <h1 class="font-display text-4xl"><?= esc($brideName) ?></h1>
        <p class="mt-6"><?= esc($settings['main_date'] ?? '') ?></p>
        <?php if(!empty($settings['cover_image'])): ?>
        <img src="<?= esc($settings['cover_image']) ?>" class="w-full h-48 object-cover rounded-xl mt-6">
        <?php endif; ?>
    </div>

    <!-- Groom Card -->
    <div class="card p-8 flex gap-6 items-center">
        <?php if(!empty($settings['groom_image'])): ?>
        <img src="<?= esc($settings['groom_image']) ?>" class="w-24 h-24 rounded-full object-cover shrink-0">
        <?php endif; ?>
        <div>
            <h3 class="font-display text-xl"><?= esc($settings['groom_name'] ?? '') ?></h3>
            <p class="text-sm text-gray-500"><?= esc($settings['groom_child_order'] ?? '') ?></p>
            <p class="text-xs mt-1">Putra <?= esc($settings['groom_father'] ?? '') ?> & <?= esc($settings['groom_mother'] ?? '') ?></p>
        </div>
    </div>

    <!-- Bride Card -->
    <div class="card p-8 flex gap-6 items-center">
        <?php if(!empty($settings['bride_image'])): ?>
        <img src="<?= esc($settings['bride_image']) ?>" class="w-24 h-24 rounded-full object-cover shrink-0">
        <?php endif; ?>
        <div>
            <h3 class="font-display text-xl"><?= esc($settings['bride_name'] ?? '') ?></h3>
            <p class="text-sm text-gray-500"><?= esc($settings['bride_child_order'] ?? '') ?></p>
            <p class="text-xs mt-1">Putri <?= esc($settings['bride_father'] ?? '') ?> & <?= esc($settings['bride_mother'] ?? '') ?></p>
        </div>
    </div>

    <!-- Event Cards -->
    <?php if(!empty($events)): foreach($events as $event): ?>
    <div class="card p-8 text-center">
        <h3 class="font-display text-xl text-[var(--primary)]"><?= esc($event['title'] ?? '') ?></h3>
        <p class="mt-4"><?= esc($event['date'] ?? '') ?></p>
        <p class="text-2xl font-bold text-[var(--primary)] my-2"><?= esc($event['time'] ?? '') ?></p>
        <p class="text-sm text-gray-500"><?= esc($event['location'] ?? '') ?></p>
        <?php if(!empty($event['map_link'])): ?>
        <a href="<?= esc($event['map_link']) ?>" target="_blank" class="inline-block mt-4 px-6 py-2 bg-[var(--primary)] text-white rounded-full text-sm">Buka Maps</a>
        <?php endif; ?>
    </div>
    <?php endforeach; endif; ?>

    <!-- Gallery Card -->
    <?php if(!empty($galleries)): ?>
    <div class="card p-8">
        <h3 class="font-display text-xl text-center mb-6">Galeri</h3>
        <div class="grid grid-cols-3 gap-2">
            <?php foreach(array_slice($galleries, 0, 6) as $gallery): ?>
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover rounded-lg">
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- RSVP Card -->
    <div class="card p-8">
        <h3 class="font-display text-xl text-center mb-6">RSVP</h3>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Nama" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 bg-gray-100 rounded-xl" required>
            <select name="status" class="w-full p-4 bg-gray-100 rounded-xl">
                <option value="attending">Hadir ✓</option>
                <option value="not_attending">Tidak Hadir ✗</option>
            </select>
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-xl font-medium">Kirim</button>
        </form>
    </div>

    <!-- Wishes Card -->
    <div class="card p-8">
        <h3 class="font-display text-xl text-center mb-6">Ucapan</h3>
        <form action="/wish" method="POST" class="space-y-4 mb-6">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Nama" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 bg-gray-100 rounded-xl" required>
            <textarea name="message" rows="2" placeholder="Ucapan..." class="w-full p-4 bg-gray-100 rounded-xl" required></textarea>
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-xl">Kirim</button>
        </form>
        <?php if(!empty($wishes)): ?>
        <div class="space-y-3 max-h-64 overflow-y-auto">
            <?php foreach($wishes as $wish): ?>
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="font-medium text-sm"><?= esc($wish['name'] ?? $wish['guest_name'] ?? 'Tamu') ?></p>
                <p class="text-gray-600 text-xs mt-1"><?= esc($wish['message'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer Card -->
    <div class="card p-8 text-center">
        <p class="font-display text-xl text-[var(--primary)]"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
        <p class="text-sm text-gray-500 mt-2">Thank you!</p>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
