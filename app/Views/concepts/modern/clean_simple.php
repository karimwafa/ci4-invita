<?php
/**
 * CLEAN & SIMPLE - Modern Minimalist Template
 * Ultra minimal design with large typography and generous whitespace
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: <?= $theme['primary'] ?>;
            --secondary: <?= $theme['secondary'] ?>;
            --accent: <?= $theme['accent'] ?>;
            --bg: <?= $theme['bg'] ?>;
            --text: <?= $theme['text'] ?>;
            --muted: <?= $theme['muted'] ?>;
        }
        body { font-family: 'Montserrat', sans-serif; background: var(--bg); color: var(--text); }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        .text-primary { color: var(--primary); }
        .bg-primary { background: var(--primary); }
        .border-primary { border-color: var(--primary); }
    </style>
</head>
<body class="min-h-screen">

<!-- Hero Section -->
<section class="min-h-screen flex items-center justify-center text-center px-6 relative">
    <?php if(!empty($settings['cover_image'])): ?>
    <div class="absolute inset-0 z-0">
        <img src="<?= esc($settings['cover_image']) ?>" class="w-full h-full object-cover opacity-20">
    </div>
    <?php endif; ?>
    <div class="relative z-10 max-w-3xl">
        <p class="text-sm uppercase tracking-[0.3em] text-primary mb-8">The Wedding Of</p>
        <h1 class="font-display text-6xl md:text-8xl font-light mb-4"><?= esc($groomName) ?></h1>
        <p class="font-display text-4xl md:text-5xl text-primary my-4">&</p>
        <h1 class="font-display text-6xl md:text-8xl font-light"><?= esc($brideName) ?></h1>
        <p class="mt-12 text-lg tracking-wide"><?= esc($settings['main_date'] ?? '') ?></p>
        <?php if(!empty($guest)): ?>
        <p class="mt-8 text-sm text-muted">Kepada Yth. <?= esc($guest['name']) ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Couple Section -->
<section class="py-24 px-6 max-w-6xl mx-auto">
    <div class="grid md:grid-cols-2 gap-16 items-center">
        <div class="text-center">
            <?php if(!empty($settings['groom_image'])): ?>
            <img src="<?= esc($settings['groom_image']) ?>" class="w-48 h-48 rounded-full mx-auto object-cover mb-6 border-4 border-primary/20">
            <?php endif; ?>
            <h3 class="font-display text-3xl mb-2"><?= esc($settings['groom_name'] ?? '') ?></h3>
            <p class="text-sm text-muted"><?= esc($settings['groom_child_order'] ?? '') ?></p>
            <p class="text-sm mt-2">Bapak <?= esc($settings['groom_father'] ?? '') ?> & Ibu <?= esc($settings['groom_mother'] ?? '') ?></p>
        </div>
        <div class="text-center">
            <?php if(!empty($settings['bride_image'])): ?>
            <img src="<?= esc($settings['bride_image']) ?>" class="w-48 h-48 rounded-full mx-auto object-cover mb-6 border-4 border-primary/20">
            <?php endif; ?>
            <h3 class="font-display text-3xl mb-2"><?= esc($settings['bride_name'] ?? '') ?></h3>
            <p class="text-sm text-muted"><?= esc($settings['bride_child_order'] ?? '') ?></p>
            <p class="text-sm mt-2">Bapak <?= esc($settings['bride_father'] ?? '') ?> & Ibu <?= esc($settings['bride_mother'] ?? '') ?></p>
        </div>
    </div>
</section>

<!-- Countdown -->
<?php if(!empty($settings['countdown_time'])): ?>
<section class="py-16 bg-primary/5 text-center">
    <h2 class="font-display text-4xl mb-8">Menghitung Hari</h2>
    <div id="countdown" class="flex justify-center gap-8 text-center">
        <div><span id="days" class="font-display text-5xl">0</span><p class="text-sm mt-2">Hari</p></div>
        <div><span id="hours" class="font-display text-5xl">0</span><p class="text-sm mt-2">Jam</p></div>
        <div><span id="mins" class="font-display text-5xl">0</span><p class="text-sm mt-2">Menit</p></div>
        <div><span id="secs" class="font-display text-5xl">0</span><p class="text-sm mt-2">Detik</p></div>
    </div>
</section>
<script>
    const target = new Date('<?= $settings['countdown_time'] ?>').getTime();
    setInterval(() => {
        const now = Date.now();
        const diff = target - now;
        if(diff > 0) {
            document.getElementById('days').textContent = Math.floor(diff / 86400000);
            document.getElementById('hours').textContent = Math.floor((diff % 86400000) / 3600000);
            document.getElementById('mins').textContent = Math.floor((diff % 3600000) / 60000);
            document.getElementById('secs').textContent = Math.floor((diff % 60000) / 1000);
        }
    }, 1000);
</script>
<?php endif; ?>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-24 px-6 max-w-4xl mx-auto text-center">
    <h2 class="font-display text-4xl mb-16">Rangkaian Acara</h2>
    <div class="grid md:grid-cols-<?= count($events) > 1 ? '2' : '1' ?> gap-12">
        <?php foreach($events as $event): ?>
        <div class="p-8 border border-primary/20 rounded-lg">
            <h3 class="font-display text-2xl mb-4"><?= esc($event['title'] ?? $event['name'] ?? '') ?></h3>
            <p class="text-lg mb-2"><?= esc($event['date'] ?? '') ?></p>
            <p class="text-primary font-medium mb-4"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm text-muted"><?= esc($event['location'] ?? '') ?></p>
            <?php if(!empty($event['map_link'])): ?>
            <a href="<?= esc($event['map_link']) ?>" target="_blank" class="inline-block mt-4 text-primary text-sm hover:underline">Lihat Peta →</a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery -->
<?php if(!empty($galleries)): ?>
<section class="py-24 px-6 bg-primary/5">
    <h2 class="font-display text-4xl text-center mb-16">Galeri</h2>
    <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach($galleries as $gallery): ?>
        <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover rounded-lg hover:opacity-80 transition cursor-pointer">
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Love Story -->
<?php if(!empty($stories)): ?>
<section class="py-24 px-6 max-w-3xl mx-auto">
    <h2 class="font-display text-4xl text-center mb-16">Kisah Cinta</h2>
    <div class="space-y-12">
        <?php foreach($stories as $story): ?>
        <div class="flex gap-6 items-start">
            <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                <span class="font-display text-xl text-primary"><?= esc($story['year'] ?? '') ?></span>
            </div>
            <div>
                <h3 class="font-display text-xl mb-2"><?= esc($story['title'] ?? '') ?></h3>
                <p class="text-muted text-sm"><?= esc($story['content'] ?? '') ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gifts -->
<?php if(!empty($gifts)): ?>
<section class="py-24 px-6 max-w-2xl mx-auto text-center">
    <h2 class="font-display text-4xl mb-8">Kirim Hadiah</h2>
    <p class="text-muted mb-12">Doa restu Anda adalah hadiah terindah. Namun jika ingin memberi hadiah:</p>
    <div class="space-y-6">
        <?php foreach($gifts as $gift): ?>
        <div class="p-6 border border-primary/20 rounded-lg">
            <p class="font-medium"><?= esc($gift['bank_name']) ?></p>
            <p class="text-2xl font-display my-2"><?= esc($gift['account_number']) ?></p>
            <p class="text-sm text-muted">a.n <?= esc($gift['account_holder'] ?? $gift['account_name'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-24 px-6 bg-primary/5">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="font-display text-4xl mb-8">Konfirmasi Kehadiran</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="hidden" name="guest_id" value="<?= $guest['id'] ?? '' ?>">
            <input type="text" name="name" placeholder="Nama Anda" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 rounded-lg border border-primary/20 bg-white" required>
            <select name="status" class="w-full p-4 rounded-lg border border-primary/20 bg-white" required>
                <option value="attending">Ya, Saya Hadir</option>
                <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
            </select>
            <input type="number" name="pax" value="1" min="1" max="5" class="w-full p-4 rounded-lg border border-primary/20 bg-white" placeholder="Jumlah Tamu">
            <button type="submit" class="w-full bg-primary text-white py-4 rounded-lg font-medium hover:opacity-90 transition">Kirim RSVP</button>
        </form>
    </div>
</section>

<!-- Wishes -->
<section class="py-24 px-6 max-w-2xl mx-auto">
    <h2 class="font-display text-4xl text-center mb-12">Ucapan & Doa</h2>
    <form action="/wish" method="POST" class="mb-12 space-y-4">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
        <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
        <input type="hidden" name="guest_id" value="<?= $guest['id'] ?? '' ?>">
        <input type="text" name="name" placeholder="Nama Anda" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 rounded-lg border border-primary/20" required>
        <textarea name="message" rows="4" placeholder="Tulis ucapan..." class="w-full p-4 rounded-lg border border-primary/20" required></textarea>
        <button type="submit" class="w-full bg-primary text-white py-4 rounded-lg">Kirim Ucapan</button>
    </form>
    <?php if(!empty($wishes)): ?>
    <div class="space-y-4 max-h-96 overflow-y-auto">
        <?php foreach($wishes as $wish): ?>
        <div class="p-4 bg-white rounded-lg shadow-sm">
            <p class="font-medium"><?= esc($wish['name'] ?? $wish['guest_name'] ?? 'Tamu') ?></p>
            <p class="text-sm text-muted mt-1"><?= esc($wish['message'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<!-- Footer -->
<footer class="py-12 text-center text-sm text-muted">
    <p class="font-display text-2xl mb-4"><?= esc($groomName) ?> & <?= esc($brideName) ?></p>
    <p><?= esc($settings['main_date'] ?? '') ?></p>
</footer>

<?= view('partials/audio_player') ?>
</body>
</html>
