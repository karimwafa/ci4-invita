<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'rose');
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
    <link href="https://fonts.googleapis.com/css2?family=Allura&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Open Sans',sans-serif;background:#fff9fa}.font-display{font-family:'Allura',cursive}.petal{width:8px;height:8px;background:var(--primary);border-radius:50%;position:absolute;animation:fall 3s linear infinite;opacity:0.6}@keyframes fall{0%{transform:translateY(-10px) rotate(0deg)}100%{transform:translateY(100vh) rotate(360deg)}}</style>
</head>
<body class="relative overflow-x-hidden">
<div class="fixed inset-0 pointer-events-none overflow-hidden"><div class="petal" style="left:10%;animation-delay:0s"></div><div class="petal" style="left:30%;animation-delay:0.5s"></div><div class="petal" style="left:50%;animation-delay:1s"></div><div class="petal" style="left:70%;animation-delay:1.5s"></div><div class="petal" style="left:90%;animation-delay:2s"></div></div>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative z-10">
    <div><p class="text-sm uppercase tracking-[0.3em] text-[var(--primary)]">Request the honor of your presence</p><h1 class="font-display text-7xl md:text-9xl mt-6 text-[var(--primary)]"><?=esc($groomName)?></h1><p class="font-display text-5xl my-4">&</p><h1 class="font-display text-7xl md:text-9xl text-[var(--primary)]"><?=esc($brideName)?></h1><p class="mt-12 text-lg"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6 relative z-10"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-48 h-48 rounded-full mx-auto object-cover border-4 border-white shadow-xl"><?php endif; ?><h3 class="font-display text-4xl mt-6"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm text-[var(--primary)]"><?=esc($settings['groom_child_order']??'')?></p></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-48 h-48 rounded-full mx-auto object-cover border-4 border-white shadow-xl"><?php endif; ?><h3 class="font-display text-4xl mt-6"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm text-[var(--primary)]"><?=esc($settings['bride_child_order']??'')?></p></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 bg-[var(--primary)]/10 relative z-10 text-center"><h2 class="font-display text-5xl text-[var(--primary)] mb-12">Wedding Celebration</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white rounded-2xl shadow-lg"><h3 class="font-display text-3xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--primary)] font-medium"><?=esc($e['time']??'')?></p><p class="text-sm text-gray-500 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 relative z-10"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-5xl text-[var(--primary)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4 bg-white p-8 rounded-2xl shadow-lg"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border rounded-xl" required><select name="status" class="w-full p-4 border rounded-xl"><option value="attending">Joyfully Accept</option><option value="not_attending">Regretfully Decline</option></select><button class="w-full p-4 bg-[var(--primary)] text-white rounded-xl">Send</button></form></div></section>
<footer class="py-8 text-center relative z-10"><p class="font-display text-3xl text-[var(--primary)]"><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
