<?php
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,400;1,400&family=Didact+Gothic&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--maroon:var(--primary)}body{font-family:'Didact Gothic',sans-serif;background:#faf5f0}.font-display{font-family:'Cormorant Infant',serif}.balinese{border:2px solid var(--maroon);background:linear-gradient(135deg,transparent 10px,#faf5f0 10px)}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="balinese p-12 max-w-lg">
        <p class="text-sm tracking-[0.3em] text-[var(--maroon)]">🕉 Om Swastiastu 🕉</p>
        <p class="mt-4 text-sm">Atas Asung Kerta Wara Nugraha Ida Sang Hyang Widhi Wasa</p>
        <h1 class="font-display italic text-5xl mt-8 text-[var(--maroon)]"><?=esc($groomName)?></h1>
        <p class="text-2xl my-4 text-[var(--maroon)]">&</p>
        <h1 class="font-display italic text-5xl text-[var(--maroon)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="balinese p-8"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--maroon)]"><?php endif; ?><h3 class="font-display italic text-2xl mt-6 text-[var(--maroon)]"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm"><?=esc($settings['groom_child_order']??'')?></p></div>
    <div class="balinese p-8"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--maroon)]"><?php endif; ?><h3 class="font-display italic text-2xl mt-6 text-[var(--maroon)]"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm"><?=esc($settings['bride_child_order']??'')?></p></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 bg-[var(--maroon)] text-white text-center"><h2 class="font-display italic text-4xl mb-12">Rangkaian Upacara</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white/10"><h3 class="font-display italic text-xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-2xl font-bold"><?=esc($e['time']??'')?></p><p class="text-sm opacity-80 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto balinese p-8 text-center"><h2 class="font-display italic text-3xl text-[var(--maroon)] mb-8">Konfirmasi Kehadiran</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Nama" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[var(--maroon)]" required><select name="status" class="w-full p-4 border border-[var(--maroon)]"><option value="attending">Hadir</option><option value="not_attending">Tidak Hadir</option></select><button class="w-full p-4 bg-[var(--maroon)] text-white">Kirim</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display italic text-xl text-[var(--maroon)]"><?=esc($groomName)?> 🕉 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
