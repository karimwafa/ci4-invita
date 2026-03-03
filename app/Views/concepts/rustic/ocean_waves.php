<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'teal');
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
    <link href="https://fonts.googleapis.com/css2?family=Yellowtail&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Poppins',sans-serif;background:linear-gradient(180deg,#e0f7fa 0%,#80deea 50%,#4dd0e1 100%);min-height:100vh}.font-display{font-family:'Yellowtail',cursive}.wave{position:fixed;bottom:0;left:0;width:200%;height:100px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='0.5' d='M0,160L48,176C96,192,192,224,288,224C384,224,480,192,576,181.3C672,171,768,181,864,186.7C960,192,1056,192,1152,176C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");background-size:50% 100%;animation:wave 10s linear infinite}@keyframes wave{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}</style>
</head>
<body class="relative overflow-x-hidden">
<div class="wave"></div>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative z-10">
    <div class="bg-white/80 backdrop-blur p-12 rounded-2xl shadow-2xl max-w-lg"><p class="text-sm uppercase tracking-[0.3em] text-[var(--primary)]">🌊 Tying the Knot 🌊</p><h1 class="font-display text-6xl mt-6 text-[var(--primary)]"><?=esc($groomName)?> & <?=esc($brideName)?></h1><p class="mt-8"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6 relative z-10"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-white/80 backdrop-blur p-8 rounded-2xl"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-white shadow-lg"><?php endif; ?><h3 class="font-display text-3xl mt-6 text-[var(--primary)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="bg-white/80 backdrop-blur p-8 rounded-2xl"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-white shadow-lg"><?php endif; ?><h3 class="font-display text-3xl mt-6 text-[var(--primary)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 relative z-10 text-center"><h2 class="font-display text-4xl text-white mb-12">🐚 Events 🐚</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-6"><?php foreach($events as $e): ?><div class="p-6 bg-white/80 backdrop-blur rounded-2xl"><h3 class="font-display text-2xl text-[var(--primary)]"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--primary)] font-bold"><?=esc($e['time']??'')?></p><p class="text-sm"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 relative z-10"><div class="max-w-md mx-auto bg-white/90 backdrop-blur p-8 rounded-2xl"><h2 class="font-display text-4xl text-center text-[var(--primary)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border rounded-xl" required><select name="status" class="w-full p-4 border rounded-xl"><option value="attending">Yes 🌊</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--primary)] text-white rounded-xl">Send</button></form></div></section>
<footer class="py-8 text-center relative z-10"><p class="font-display text-2xl text-white"><?=esc($groomName)?> 🌊 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
