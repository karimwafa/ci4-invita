<?php
/**
 * VERTICAL SCROLL - Single column vertical storytelling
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
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+Pro:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { --primary: <?= $theme['primary'] ?>; --bg: <?= $theme['bg'] ?>; }
        body { font-family: 'Source Sans Pro', sans-serif; background: var(--bg); }
        .font-display { font-family: 'Libre Baskerville', serif; }
        .fade-in { animation: fadeIn 1s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
<div class="max-w-2xl mx-auto px-6 py-20">
    <!-- Hero -->
    <section class="text-center mb-32 fade-in">
        <p class="text-sm uppercase tracking-[0.5em] text-[var(--primary)]">Wedding Invitation</p>
        <h1 class="font-display text-5xl md:text-6xl mt-8 leading-tight"><?= esc($groomName) ?><br><span class="text-[var(--primary)]">&</span><br><?= esc($brideName) ?></h1>
        <p class="mt-12 text-lg"><?= esc($settings['main_date'] ?? '') ?></p>
        <?php if(!empty($guest)): ?><p class="mt-8 text-sm text-gray-500">Dear <?= esc($guest['name']) ?></p><?php endif; ?>
    </section>

    <!-- Cover Image -->
    <?php if(!empty($settings['cover_image'])): ?>
    <section class="mb-32"><img src="<?= esc($settings['cover_image']) ?>" class="w-full rounded-lg shadow-xl"></section>
    <?php endif; ?>

    <!-- The Groom -->
    <section class="mb-32 text-center">
        <?php if(!empty($settings['groom_image'])): ?><img src="<?= esc($settings['groom_image']) ?>" class="w-48 h-48 rounded-full mx-auto object-cover mb-8"><?php endif; ?>
        <h2 class="font-display text-3xl"><?= esc($settings['groom_name'] ?? '') ?></h2>
        <p class="text-[var(--primary)] mt-2"><?= esc($settings['groom_child_order'] ?? '') ?></p>
        <p class="mt-4 text-gray-600">Putra dari Bapak <?= esc($settings['groom_father'] ?? '') ?> & Ibu <?= esc($settings['groom_mother'] ?? '') ?></p>
    </section>

    <!-- The Bride -->
    <section class="mb-32 text-center">
        <?php if(!empty($settings['bride_image'])): ?><img src="<?= esc($settings['bride_image']) ?>" class="w-48 h-48 rounded-full mx-auto object-cover mb-8"><?php endif; ?>
        <h2 class="font-display text-3xl"><?= esc($settings['bride_name'] ?? '') ?></h2>
        <p class="text-[var(--primary)] mt-2"><?= esc($settings['bride_child_order'] ?? '') ?></p>
        <p class="mt-4 text-gray-600">Putri dari Bapak <?= esc($settings['bride_father'] ?? '') ?> & Ibu <?= esc($settings['bride_mother'] ?? '') ?></p>
    </section>

    <!-- Events -->
    <?php if(!empty($events)): ?>
    <section class="mb-32">
        <h2 class="font-display text-3xl text-center mb-12">Rangkaian Acara</h2>
        <?php foreach($events as $event): ?>
        <div class="text-center mb-12 p-8 border border-[var(--primary)]/20 rounded-lg">
            <h3 class="font-display text-xl"><?= esc($event['title'] ?? '') ?></h3>
            <p class="mt-4"><?= esc($event['date'] ?? '') ?></p>
            <p class="text-2xl text-[var(--primary)] font-semibold my-2"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-gray-500 text-sm"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <!-- Gallery -->
    <?php if(!empty($galleries)): ?>
    <section class="mb-32">
        <h2 class="font-display text-3xl text-center mb-12">Galeri</h2>
        <div class="space-y-4">
            <?php foreach($galleries as $gallery): ?>
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full rounded-lg">
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- RSVP -->
    <section class="mb-32">
        <h2 class="font-display text-3xl text-center mb-8">RSVP</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Nama Lengkap" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border rounded-lg" required>
            <select name="status" class="w-full p-4 border rounded-lg">
                <option value="attending">Ya, Saya Hadir</option>
                <option value="not_attending">Maaf, Tidak Bisa</option>
            </select>
            <input type="number" name="pax" value="1" min="1" max="5" class="w-full p-4 border rounded-lg">
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-lg">Kirim RSVP</button>
        </form>
    </section>

    <!-- Wishes -->
    <section class="mb-32">
        <h2 class="font-display text-3xl text-center mb-8">Ucapan</h2>
        <form action="/wish" method="POST" class="space-y-4 mb-8">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Nama" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border rounded-lg" required>
            <textarea name="message" rows="3" placeholder="Tulis ucapan..." class="w-full p-4 border rounded-lg" required></textarea>
            <button class="w-full p-4 bg-[var(--primary)] text-white rounded-lg">Kirim</button>
        </form>
        <?php if(!empty($wishes)): ?>
        <div class="space-y-4">
            <?php foreach(array_slice($wishes, 0, 5) as $wish): ?>
            <div class="p-4 bg-white rounded-lg shadow-sm">
                <p class="font-medium"><?= esc($wish['name'] ?? $wish['guest_name'] ?? 'Tamu') ?></p>
                <p class="text-gray-600 text-sm mt-1"><?= esc($wish['message'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer class="text-center py-12">
        <p class="font-display text-2xl text-[var(--primary)]"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
        <p class="text-sm text-gray-500 mt-2"><?= esc($settings['main_date'] ?? '') ?></p>
    </footer>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
