<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'stone');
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
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;1,400&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'Jost',sans-serif}.font-display{font-family:'Lora',serif}</style>
</head>
<body>
<section class="h-screen relative">
    <?php if(!empty($settings['cover_image'])): ?><img src="<?=esc($settings['cover_image'])?>" class="absolute inset-0 w-full h-full object-cover"><?php endif; ?>
    <div class="absolute inset-0 bg-gradient-to-b from-black/30 to-black/60"></div>
    <div class="absolute inset-0 flex items-end justify-center pb-20 text-white text-center">
        <div><p class="text-sm tracking-[0.5em] mb-4">THE WEDDING OF</p><h1 class="font-display text-6xl md:text-8xl"><?=esc($groomName)?> & <?=esc($brideName)?></h1><p class="mt-6"><?=esc($settings['main_date']??'')?></p></div>
    </div>
</section>
<section class="grid md:grid-cols-2">
    <div class="relative h-[50vh]"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="absolute inset-0 w-full h-full object-cover"><?php endif; ?><div class="absolute inset-0 bg-black/40 flex items-center justify-center text-white text-center"><div><h3 class="font-display text-3xl"><?=esc($settings['groom_name']??'')?></h3><p class="mt-2 text-sm"><?=esc($settings['groom_child_order']??'')?></p></div></div></div>
    <div class="relative h-[50vh]"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="absolute inset-0 w-full h-full object-cover"><?php endif; ?><div class="absolute inset-0 bg-black/40 flex items-center justify-center text-white text-center"><div><h3 class="font-display text-3xl"><?=esc($settings['bride_name']??'')?></h3><p class="mt-2 text-sm"><?=esc($settings['bride_child_order']??'')?></p></div></div></div>
</section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-4xl mb-12">Save The Date</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-6 border"><h3 class="font-display text-xl"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--primary)] font-bold"><?=esc($e['time']??'')?></p><p class="text-sm text-gray-500 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<?php if(!empty($galleries)): ?><section class="grid grid-cols-2 md:grid-cols-4"><?php foreach($galleries as $g): ?><img src="<?=esc($g['image_path'])?>" class="w-full aspect-square object-cover"><?php endforeach; ?></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-4xl mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Nama" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border rounded" required><select name="status" class="w-full p-4 border rounded"><option value="attending">Hadir</option><option value="not_attending">Tidak Hadir</option></select><input type="number" name="pax" value="1" min="1" max="5" class="w-full p-4 border rounded"><button class="w-full p-4 bg-[var(--primary)] text-white rounded">Kirim</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-xl"><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
