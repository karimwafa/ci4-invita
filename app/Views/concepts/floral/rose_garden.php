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
    <link href="https://fonts.googleapis.com/css2?family=Sacramento&family=Nunito:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Nunito',sans-serif;background:#fff}.font-display{font-family:'Sacramento',cursive}.rose-pattern{background-image:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ctext x='30' y='35' font-size='20' text-anchor='middle' fill='%23ffc0cb' opacity='0.2'%3E🌹%3C/text%3E%3C/svg%3E")}</style>
</head>
<body class="rose-pattern">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="bg-white/90 p-12 rounded-3xl shadow-2xl max-w-lg border-4 border-[var(--primary)]/20"><p class="text-sm uppercase tracking-[0.3em] text-[var(--primary)]">🌹 Forever in Love 🌹</p><h1 class="font-display text-7xl mt-6 text-[var(--primary)]"><?=esc($groomName)?></h1><p class="font-display text-5xl my-2 text-[var(--primary)]">&</p><h1 class="font-display text-7xl text-[var(--primary)]"><?=esc($brideName)?></h1><p class="mt-8"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-white p-8 rounded-3xl shadow-lg"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--primary)]/30"><?php endif; ?><h3 class="font-display text-4xl mt-6 text-[var(--primary)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="bg-white p-8 rounded-3xl shadow-lg"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--primary)]/30"><?php endif; ?><h3 class="font-display text-4xl mt-6 text-[var(--primary)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-5xl text-[var(--primary)] mb-12">🌹 Events 🌹</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="bg-white p-8 rounded-2xl shadow-lg"><h3 class="font-display text-3xl text-[var(--primary)]"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--primary)] font-bold"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto bg-white p-8 rounded-3xl shadow-xl"><h2 class="font-display text-5xl text-center text-[var(--primary)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--primary)]/30 rounded-xl" required><select name="status" class="w-full p-4 border-2 border-[var(--primary)]/30 rounded-xl"><option value="attending">Yes 🌹</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--primary)] text-white rounded-xl">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-4xl text-[var(--primary)]"><?=esc($groomName)?> 🌹 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
