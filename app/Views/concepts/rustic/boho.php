<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'terracotta');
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
    <link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&family=Nunito:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--terracotta:#c45d35}body{font-family:'Nunito',sans-serif;background:#fdf6f0}.font-display{font-family:'Kaushan Script',cursive}.boho{background:linear-gradient(to right,transparent 10px,#fdf6f0 10px),repeating-linear-gradient(0deg,transparent,transparent 10px,<?=$theme['primary']?>10 10px,<?=$theme['primary']?>10 11px)}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="border-4 border-[var(--terracotta)] p-12 max-w-lg relative">
        <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-[#fdf6f0] px-4 text-4xl">🌾</div>
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--terracotta)]">Join us for the wedding of</p>
        <h1 class="font-display text-5xl mt-6 text-[var(--terracotta)]"><?=esc($groomName)?></h1>
        <p class="text-2xl my-4 text-[var(--terracotta)]">&</p>
        <h1 class="font-display text-5xl text-[var(--terracotta)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
        <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 bg-[#fdf6f0] px-4 text-4xl">🌻</div>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--terracotta)]"><?php endif; ?><h3 class="font-display text-3xl mt-6 text-[var(--terracotta)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--terracotta)]"><?php endif; ?><h3 class="font-display text-3xl mt-6 text-[var(--terracotta)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center bg-[var(--terracotta)]/10"><h2 class="font-display text-4xl text-[var(--terracotta)] mb-12">🌾 Celebration 🌾</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white border-2 border-[var(--terracotta)]/30"><h3 class="font-display text-2xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--terracotta)] font-bold"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-4xl text-[var(--terracotta)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--terracotta)]/30 rounded" required><select name="status" class="w-full p-4 border-2 border-[var(--terracotta)]/30 rounded"><option value="attending">Yes</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--terracotta)] text-white rounded">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-2xl text-[var(--terracotta)]"><?=esc($groomName)?> 🌻 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
