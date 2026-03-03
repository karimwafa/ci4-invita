<?php
/**
 * JAVANESE BATIK - Traditional Javanese batik patterns
 */
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'burgundy');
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { --maroon: #800020; --gold: #d4af37; --cream: #fdf8f0; }
        body { font-family: 'Poppins', sans-serif; background: var(--cream); }
        .font-display { font-family: 'Playfair Display', serif; }
        .batik-pattern { 
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0L60 30L30 60L0 30z' fill='none' stroke='%23d4af37' stroke-width='0.5' opacity='0.3'/%3E%3Ccircle cx='30' cy='30' r='8' fill='none' stroke='%23800020' stroke-width='0.5' opacity='0.3'/%3E%3C/svg%3E");
        }
        .batik-border { border: 4px solid var(--maroon); border-image: repeating-linear-gradient(45deg, var(--maroon), var(--maroon) 10px, var(--gold) 10px, var(--gold) 20px) 4; }
    </style>
</head>
<body class="batik-pattern">

<!-- Hero -->
<section class="min-h-screen flex items-center justify-center p-6">
    <div class="bg-[var(--cream)] p-12 md:p-16 text-center max-w-xl batik-border shadow-2xl">
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--maroon)]">Undangan Pernikahan</p>
        <div class="my-8">
            <svg class="w-24 h-24 mx-auto text-[var(--gold)]" viewBox="0 0 100 100" fill="currentColor">
                <path d="M50 10 L90 50 L50 90 L10 50 Z M50 25 L75 50 L50 75 L25 50 Z" fill="none" stroke="currentColor" stroke-width="2"/>
                <circle cx="50" cy="50" r="10" />
            </svg>
        </div>
        <h1 class="font-display text-5xl md:text-6xl text-[var(--maroon)]"><?= esc($groomName) ?></h1>
        <p class="text-[var(--gold)] text-3xl my-4">&</p>
        <h1 class="font-display text-5xl md:text-6xl text-[var(--maroon)]"><?= esc($brideName) ?></h1>
        <div class="flex items-center justify-center gap-4 my-8">
            <div class="w-16 h-px bg-[var(--gold)]"></div>
            <span class="text-[var(--gold)]">❋</span>
            <div class="w-16 h-px bg-[var(--gold)]"></div>
        </div>
        <p class="text-lg"><?= esc($settings['main_date'] ?? '') ?></p>
        <?php if(!empty($guest)): ?>
        <p class="mt-8 text-sm text-[var(--maroon)]">Kepada Yth. <?= esc($guest['name']) ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Quote -->
<?php if(!empty($settings['quote'])): ?>
<section class="py-16 px-6 bg-[var(--maroon)] text-[var(--cream)]">
    <div class="max-w-2xl mx-auto text-center">
        <p class="text-xl italic">"<?= esc($settings['quote']) ?>"</p>
        <p class="mt-4 text-[var(--gold)]">— <?= esc($settings['quote_source'] ?? '') ?></p>
    </div>
</section>
<?php endif; ?>

<!-- Couple -->
<section class="py-20 px-6">
    <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 text-center">
        <div class="bg-[var(--cream)] p-8 batik-border">
            <?php if(!empty($settings['groom_image'])): ?>
            <img src="<?= esc($settings['groom_image']) ?>" class="w-40 h-40 mx-auto object-cover border-4 border-[var(--gold)]">
            <?php endif; ?>
            <h3 class="font-display text-3xl text-[var(--maroon)] mt-6"><?= esc($settings['groom_name'] ?? '') ?></h3>
            <p class="text-sm text-[var(--gold)] mt-2"><?= esc($settings['groom_child_order'] ?? '') ?></p>
            <p class="text-sm mt-4">Putra dari<br>Bapak <?= esc($settings['groom_father'] ?? '') ?><br>& Ibu <?= esc($settings['groom_mother'] ?? '') ?></p>
        </div>
        <div class="bg-[var(--cream)] p-8 batik-border">
            <?php if(!empty($settings['bride_image'])): ?>
            <img src="<?= esc($settings['bride_image']) ?>" class="w-40 h-40 mx-auto object-cover border-4 border-[var(--gold)]">
            <?php endif; ?>
            <h3 class="font-display text-3xl text-[var(--maroon)] mt-6"><?= esc($settings['bride_name'] ?? '') ?></h3>
            <p class="text-sm text-[var(--gold)] mt-2"><?= esc($settings['bride_child_order'] ?? '') ?></p>
            <p class="text-sm mt-4">Putri dari<br>Bapak <?= esc($settings['bride_father'] ?? '') ?><br>& Ibu <?= esc($settings['bride_mother'] ?? '') ?></p>
        </div>
    </div>
</section>

<!-- Events -->
<?php if(!empty($events)): ?>
<section class="py-20 px-6 bg-[var(--maroon)]">
    <h2 class="font-display text-4xl text-center text-[var(--gold)] mb-16">Rangkaian Acara</h2>
    <div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-8">
        <?php foreach($events as $event): ?>
        <div class="bg-[var(--cream)] p-8 text-center">
            <h3 class="font-display text-2xl text-[var(--maroon)]"><?= esc($event['title'] ?? '') ?></h3>
            <p class="mt-4"><?= esc($event['date'] ?? '') ?></p>
            <p class="text-2xl font-bold text-[var(--gold)] my-2"><?= esc($event['time'] ?? '') ?></p>
            <p class="text-sm text-gray-600"><?= esc($event['location'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Gallery -->
<?php if(!empty($galleries)): ?>
<section class="py-20 px-6">
    <h2 class="font-display text-4xl text-center text-[var(--maroon)] mb-16">Galeri</h2>
    <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-4">
        <?php foreach($galleries as $gallery): ?>
        <div class="border-4 border-[var(--gold)] p-1 bg-[var(--cream)]">
            <img src="<?= esc($gallery['image_path']) ?>" class="w-full aspect-square object-cover">
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP -->
<section class="py-20 px-6 bg-[var(--maroon)]">
    <div class="max-w-md mx-auto bg-[var(--cream)] p-12 batik-border text-center">
        <h2 class="font-display text-4xl text-[var(--maroon)] mb-8">Konfirmasi Kehadiran</h2>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
            <input type="text" name="name" placeholder="Nama Lengkap" value="<?= esc($guest['name'] ?? '') ?>" class="w-full p-4 border-2 border-[var(--maroon)]" required>
            <select name="status" class="w-full p-4 border-2 border-[var(--maroon)]">
                <option value="attending">Ya, Saya Hadir</option>
                <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
            </select>
            <button class="w-full p-4 bg-[var(--maroon)] text-[var(--gold)] font-bold">Kirim RSVP</button>
        </form>
    </div>
</section>

<footer class="py-12 text-center">
    <p class="font-display text-2xl text-[var(--maroon)]"><?= esc($groomName) ?> ❋ <?= esc($brideName) ?></p>
</footer>
<?= view('partials/audio_player') ?>
</body>
</html>
