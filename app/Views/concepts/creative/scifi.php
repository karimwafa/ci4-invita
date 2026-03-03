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
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Rajdhani',sans-serif;background:linear-gradient(135deg,#0a0a1a 0%,#1a1a3a 100%);color:#fff;min-height:100vh}.font-display{font-family:'Orbitron',sans-serif}.glow{text-shadow:0 0 10px var(--primary),0 0 20px var(--primary),0 0 30px var(--primary)}.circuit{background-image:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0v60M0 30h60' stroke='%23ffffff' stroke-width='0.5' opacity='0.05'/%3E%3C/svg%3E")}</style>
</head>
<body class="circuit">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div><p class="text-sm tracking-[0.5em] text-[var(--primary)] animate-pulse">INITIALIZING WEDDING PROTOCOL</p><h1 class="font-display text-5xl md:text-7xl mt-8 glow"><?=esc($groomName)?></h1><p class="text-3xl my-4 text-[var(--primary)]">&lt;3</p><h1 class="font-display text-5xl md:text-7xl glow"><?=esc($brideName)?></h1><p class="mt-12 font-display text-[var(--primary)]"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="border border-[var(--primary)]/30 p-6 bg-white/5"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover rounded-full border-2 border-[var(--primary)]"><?php endif; ?><h3 class="font-display text-xl mt-6 text-[var(--primary)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="border border-[var(--primary)]/30 p-6 bg-white/5"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover rounded-full border-2 border-[var(--primary)]"><?php endif; ?><h3 class="font-display text-xl mt-6 text-[var(--primary)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6"><h2 class="font-display text-3xl text-center text-[var(--primary)] mb-12">&gt;&gt; EVENTS &lt;&lt;</h2><div class="max-w-2xl mx-auto space-y-4"><?php foreach($events as $e): ?><div class="p-6 border border-[var(--primary)]/30 bg-white/5"><h3 class="font-display text-[var(--primary)]"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm opacity-70"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto"><h2 class="font-display text-3xl text-center text-[var(--primary)] mb-8">&gt;&gt; RSVP &lt;&lt;</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="ENTER NAME" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-white/10 border border-[var(--primary)] font-display" required><select name="status" class="w-full p-4 bg-white/10 border border-[var(--primary)] font-display"><option value="attending" class="text-black">ACCEPT</option><option value="not_attending" class="text-black">DECLINE</option></select><button class="w-full p-4 bg-[var(--primary)] font-display">TRANSMIT &gt;&gt;</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-[var(--primary)]"><?=esc($groomName)?> &lt;3 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
