<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'stone');
$groomName = !empty($settings['groom_nickname']) ? $settings['groom_nickname'] : ($settings['groom_name'] ?? 'Groom');
$brideName = !empty($settings['bride_nickname']) ? $settings['bride_nickname'] : ($settings['bride_name'] ?? 'Bride');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($wedding['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Roboto',sans-serif;background:#111;color:#fff}.font-display{font-family:'Abril Fatface',serif}.gradient-text{background:linear-gradient(135deg,#667eea,#764ba2,#f093fb);-webkit-background-clip:text;-webkit-text-fill-color:transparent}</style>
</head>
<body class="min-h-screen">
<section class="min-h-screen flex items-center justify-center text-center px-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-purple-900/20 via-transparent to-pink-900/20"></div>
    <div class="relative z-10"><p class="text-sm tracking-[0.5em] text-purple-400">WEDDING</p><h1 class="font-display text-6xl md:text-8xl mt-6 gradient-text"><?=esc($groomName)?></h1><p class="text-4xl my-4 text-pink-400">&</p><h1 class="font-display text-6xl md:text-8xl gradient-text"><?=esc($brideName)?></h1><p class="mt-12"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-gradient-to-br from-purple-900/30 to-pink-900/30 p-8 rounded-2xl"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-2 border-purple-500"><?php endif; ?><h3 class="font-display text-2xl mt-6 gradient-text"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="bg-gradient-to-br from-pink-900/30 to-purple-900/30 p-8 rounded-2xl"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-2 border-pink-500"><?php endif; ?><h3 class="font-display text-2xl mt-6 gradient-text"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-4xl gradient-text mb-12">Events</h2><div class="max-w-2xl mx-auto space-y-6"><?php foreach($events as $e): ?><div class="p-6 bg-gradient-to-r from-purple-900/30 via-pink-900/30 to-purple-900/30 rounded-xl"><h3 class="font-display text-xl text-purple-300"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm opacity-70"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto"><h2 class="font-display text-4xl text-center gradient-text mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-white/10 border border-purple-500/30 rounded-xl" required><select name="status" class="w-full p-4 bg-white/10 border border-purple-500/30 rounded-xl"><option value="attending" class="text-black">Yes</option><option value="not_attending" class="text-black">No</option></select><button class="w-full p-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl font-bold">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-xl gradient-text"><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
