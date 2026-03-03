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
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&family=Quicksand:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--mustard:var(--primary)}body{font-family:'Quicksand',sans-serif;background:#fdfaf3}.font-display{font-family:'Amatic SC',cursive}.sunflower{text-shadow:2px 2px 0 var(--mustard)}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="max-w-lg"><p class="text-sm uppercase tracking-[0.3em] text-[var(--mustard)]">🌻 Wedding Day 🌻</p><h1 class="font-display text-7xl md:text-9xl mt-6 sunflower"><?=esc($groomName)?></h1><p class="font-display text-5xl my-4 text-[var(--mustard)]">&</p><h1 class="font-display text-7xl md:text-9xl sunflower"><?=esc($brideName)?></h1><p class="mt-12 text-lg"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6 bg-[var(--mustard)]/10"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-white p-8 rounded-xl shadow-lg"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-[var(--mustard)]"><?php endif; ?><h3 class="font-display text-4xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="bg-white p-8 rounded-xl shadow-lg"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-[var(--mustard)]"><?php endif; ?><h3 class="font-display text-4xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-6xl text-[var(--mustard)] mb-12">🌻 Schedule 🌻</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="bg-white p-8 rounded-xl shadow-lg border-2 border-[var(--mustard)]"><h3 class="font-display text-3xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="font-display text-4xl text-[var(--mustard)]"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 bg-[var(--mustard)]"><div class="max-w-md mx-auto bg-white p-8 rounded-xl"><h2 class="font-display text-5xl text-center mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--mustard)] rounded-lg" required><select name="status" class="w-full p-4 border-2 border-[var(--mustard)] rounded-lg"><option value="attending">Yes 🌻</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--mustard)] text-white rounded-lg font-display text-2xl">Send!</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-4xl"><?=esc($groomName)?> 🌻 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
