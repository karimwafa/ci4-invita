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
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--teal:#0d9488;--sand:#f5f0e6}body{font-family:'Open Sans',sans-serif;background:var(--sand)}.font-display{font-family:'Pacifico',cursive}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative">
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-[var(--teal)]/20 to-transparent"></div>
    <div><p class="text-sm uppercase tracking-[0.3em] text-[var(--teal)]">Beach Wedding</p><h1 class="font-display text-5xl md:text-7xl mt-6 text-[var(--teal)]"><?=esc($groomName)?> & <?=esc($brideName)?></h1><p class="mt-8 text-lg">🌊 <?=esc($settings['main_date']??'')?> 🌊</p></div>
</section>
<section class="py-20 px-6 bg-[var(--teal)]/10"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-white shadow-lg"><?php endif; ?><h3 class="font-display text-2xl mt-6 text-[var(--teal)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-white shadow-lg"><?php endif; ?><h3 class="font-display text-2xl mt-6 text-[var(--teal)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-4xl text-[var(--teal)] mb-12">🐚 Events 🐚</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white rounded-2xl shadow-lg"><h3 class="font-display text-xl text-[var(--teal)]"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--teal)] font-bold"><?=esc($e['time']??'')?></p><p class="text-sm text-gray-500 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<?php if(!empty($galleries)): ?><section class="py-20 px-6 bg-[var(--teal)]"><div class="max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-4"><?php foreach($galleries as $g): ?><img src="<?=esc($g['image_path'])?>" class="w-full aspect-square object-cover rounded-lg"><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-4xl text-[var(--teal)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border rounded-xl" required><select name="status" class="w-full p-4 border rounded-xl"><option value="attending">Yes!</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--teal)] text-white rounded-xl">Send 🌊</button></form></div></section>
<footer class="py-8 text-center bg-[var(--teal)]/10"><p class="font-display text-xl text-[var(--teal)]"><?=esc($groomName)?> 🌊 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
