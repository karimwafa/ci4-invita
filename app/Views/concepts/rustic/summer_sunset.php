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
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--terra:var(--primary)}body{font-family:'Roboto',sans-serif;background:linear-gradient(135deg,#ffc300 0%,#ff8c00 50%,#ff5733 100%);min-height:100vh}.font-display{font-family:'Lobster',cursive}</style>
</head>
<body class="text-white">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div><p class="text-sm tracking-[0.5em]">☀️ SUMMER WEDDING ☀️</p><h1 class="font-display text-6xl md:text-8xl mt-6"><?=esc($groomName)?></h1><p class="text-4xl my-4">&</p><h1 class="font-display text-6xl md:text-8xl"><?=esc($brideName)?></h1><p class="mt-12 text-xl"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-white/20 backdrop-blur p-8 rounded-2xl"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-white"><?php endif; ?><h3 class="font-display text-3xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="bg-white/20 backdrop-blur p-8 rounded-2xl"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-white"><?php endif; ?><h3 class="font-display text-3xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-5xl mb-12">☀️ Events ☀️</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="bg-white/20 backdrop-blur p-6 rounded-2xl"><h3 class="font-display text-2xl"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?></p><p class="text-2xl font-bold"><?=esc($e['time']??'')?></p><p class="text-sm opacity-80"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto bg-white text-gray-900 p-8 rounded-2xl"><h2 class="font-display text-4xl text-center text-[var(--terra)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-orange-300 rounded-xl" required><select name="status" class="w-full p-4 border-2 border-orange-300 rounded-xl"><option value="attending">Yes ☀️</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-xl font-bold">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-3xl"><?=esc($groomName)?> ☀️ <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
