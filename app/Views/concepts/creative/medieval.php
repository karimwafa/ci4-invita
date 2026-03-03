<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'gold');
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
    <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Crimson+Pro:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--gold:var(--primary);--parchment:#f5e6c8}body{font-family:'Crimson Pro',serif;background:var(--parchment);background-image:url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Crect width='100' height='100' fill='%23f5e6c8'/%3E%3Cpath d='M0 0h100v1H0zM0 10h100v1H0zM0 20h100v1H0zM0 30h100v1H0zM0 40h100v1H0zM0 50h100v1H0zM0 60h100v1H0zM0 70h100v1H0zM0 80h100v1H0zM0 90h100v1H0z' fill='var(--primary)' opacity='0.3'/%3E%3C/svg%3E")}.font-display{font-family:'UnifrakturMaguntia',cursive}.medieval{border:4px double var(--gold);background:#faf5e8}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-xl mx-auto medieval p-8 md:p-12">
    <header class="text-center"><?php if(!empty($settings['cover_image'])): ?><img src="<?=esc($settings['cover_image'])?>" class="w-24 h-24 mx-auto rounded-full border-4 border-[var(--gold)] mb-6"><?php else: ?><div class="text-6xl mb-6">⚔️</div><?php endif; ?><p class="text-sm uppercase tracking-widest text-[var(--gold)]">Hear Ye, Hear Ye!</p></header>
    <main class="text-center py-8">
        <p class="text-lg">On this day, let it be known that</p>
        <h1 class="font-display text-5xl md:text-6xl mt-4 text-[var(--gold)]"><?=esc($groomName)?></h1>
        <p class="text-lg my-2">shall take the hand of</p>
        <h1 class="font-display text-5xl md:text-6xl text-[var(--gold)]"><?=esc($brideName)?></h1>
        <p class="text-lg mt-4">in holy matrimony</p>
        <div class="my-8 text-4xl">👑</div>
        <p class="text-xl font-bold"><?=esc($settings['main_date']??'')?></p>
    </main>
    <?php if(!empty($events)): ?>
    <div class="border-t-2 border-b-2 border-[var(--gold)]/30 py-8 my-8">
        <?php foreach($events as $e): ?>
        <div class="text-center mb-6 last:mb-0"><h3 class="font-display text-2xl text-[var(--gold)]"><?=esc($e['title']??'')?></h3><p><?=esc($e['date']??'')?> at <?=esc($e['time']??'')?></p><p class="text-sm"><?=esc($e['location']??'')?></p></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <footer>
        <h3 class="text-center font-display text-xl text-[var(--gold)] mb-4">Send Your Reply</h3>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="Your Noble Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--gold)] bg-transparent text-center" required>
            <select name="status" class="w-full p-4 border-2 border-[var(--gold)] bg-transparent text-center"><option value="attending">I shall attend! ⚔️</option><option value="not_attending">Alas, I cannot</option></select>
            <button class="w-full p-4 bg-[var(--gold)] text-white">Send by Raven 🦅</button>
        </form>
    </footer>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
