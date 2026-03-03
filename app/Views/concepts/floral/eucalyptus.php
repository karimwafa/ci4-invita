<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'sage');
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
    <link href="https://fonts.googleapis.com/css2?family=Spectral:ital,wght@0,400;1,400&family=Mulish:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--green:var(--primary)}body{font-family:'Mulish',sans-serif;background:#f8faf5}.font-display{font-family:'Spectral',serif}.leaf{color:var(--green)}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative">
    <div class="absolute top-0 left-0 text-8xl opacity-10 leaf">🌿</div>
    <div class="absolute bottom-0 right-0 text-8xl opacity-10 leaf">🌿</div>
    <div><p class="text-sm uppercase tracking-[0.3em] leaf">Wedding Invitation</p><h1 class="font-display italic text-5xl md:text-6xl mt-6"><?=esc($groomName)?></h1><p class="leaf text-2xl my-4">&</p><h1 class="font-display italic text-5xl md:text-6xl"><?=esc($brideName)?></h1><div class="flex justify-center gap-2 mt-8 text-4xl">🌿</div><p class="mt-4"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--green)]/20"><?php endif; ?><h3 class="font-display italic text-2xl mt-6"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm leaf"><?=esc($settings['groom_child_order']??'')?></p></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--green)]/20"><?php endif; ?><h3 class="font-display italic text-2xl mt-6"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm leaf"><?=esc($settings['bride_child_order']??'')?></p></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display italic text-4xl leaf mb-12">🌿 Events 🌿</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white border border-[var(--green)]/20 rounded-lg"><h3 class="font-display"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl leaf font-medium"><?=esc($e['time']??'')?></p><p class="text-sm text-gray-500 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<?php if(!empty($galleries)): ?><section class="py-20 px-6 bg-[var(--green)]/5"><div class="max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-4"><?php foreach($galleries as $g): ?><img src="<?=esc($g['image_path'])?>" class="w-full aspect-square object-cover rounded-lg"><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display italic text-4xl leaf mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[var(--green)]/30 rounded-lg" required><select name="status" class="w-full p-4 border border-[var(--green)]/30 rounded-lg"><option value="attending">Yes</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--green)] text-white rounded-lg">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display italic text-xl leaf"><?=esc($groomName)?> 🌿 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
