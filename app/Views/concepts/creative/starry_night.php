<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'midnight');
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
    <link href="https://fonts.googleapis.com/css2?family=Nixie+One&family=Quicksand:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Quicksand',sans-serif;background:linear-gradient(180deg,#0d1b2a 0%,#1b263b 50%,#0d1b2a 100%);color:#fff;min-height:100vh}.font-display{font-family:'Nixie One',cursive}.star{position:absolute;background:#fff;border-radius:50%;animation:twinkle 2s infinite}.moon{background:radial-gradient(circle at 30% 30%,#ffffc7,#ffff99)}@keyframes twinkle{0%,100%{opacity:1}50%{opacity:0.3}}</style>
</head>
<body class="relative overflow-hidden">
<div class="fixed inset-0 pointer-events-none"><?php for($i=0;$i<30;$i++): ?><div class="star" style="width:<?=rand(1,3)?>px;height:<?=rand(1,3)?>px;left:<?=rand(0,100)?>%;top:<?=rand(0,100)?>%;animation-delay:<?=rand(0,200)/100?>s"></div><?php endfor; ?></div>
<div class="fixed top-10 right-10 w-20 h-20 rounded-full moon opacity-80"></div>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative z-10">
    <div><p class="text-sm tracking-[0.5em] text-yellow-200">✦ UNDER THE STARS ✦</p><h1 class="font-display text-5xl md:text-7xl mt-8"><?=esc($groomName)?></h1><p class="text-3xl my-4 text-yellow-200">&</p><h1 class="font-display text-5xl md:text-7xl"><?=esc($brideName)?></h1><p class="mt-12 text-yellow-100"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6 relative z-10"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-yellow-200/30"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-yellow-200/30"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 relative z-10 text-center"><h2 class="font-display text-4xl text-yellow-200 mb-12">✦ Events ✦</h2><div class="max-w-2xl mx-auto space-y-6"><?php foreach($events as $e): ?><div class="p-6 border border-yellow-200/30 bg-white/5 backdrop-blur"><h3 class="font-display text-xl text-yellow-200"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm opacity-70"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 relative z-10"><div class="max-w-md mx-auto"><h2 class="font-display text-4xl text-center text-yellow-200 mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-white/10 border border-yellow-200/30 rounded" required><select name="status" class="w-full p-4 bg-white/10 border border-yellow-200/30 rounded"><option value="attending" class="text-black">Yes ✦</option><option value="not_attending" class="text-black">No</option></select><button class="w-full p-4 bg-yellow-200 text-black rounded font-bold">Send</button></form></div></section>
<footer class="py-8 text-center relative z-10"><p class="font-display text-xl text-yellow-200"><?=esc($groomName)?> ✦ <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
