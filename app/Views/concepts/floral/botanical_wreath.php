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
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;1,400&family=Josefin+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--green:var(--primary)}body{font-family:'Josefin Sans',sans-serif;background:#fafdf7}.font-display{font-family:'Lora',serif}.wreath{border:2px dashed var(--green);border-radius:50%;padding:40px;position:relative}.wreath::before,.wreath::after{content:'🌿';position:absolute;font-size:24px}.wreath::before{top:-15px;left:50%;transform:translateX(-50%)}.wreath::after{bottom:-15px;left:50%;transform:translateX(-50%) rotate(180deg)}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="wreath"><p class="text-sm uppercase tracking-[0.3em]" style="color:var(--green)">Together With Their Families</p><h1 class="font-display italic text-5xl mt-6" style="color:var(--green)"><?=esc($groomName)?></h1><p class="text-2xl my-4" style="color:var(--green)">&</p><h1 class="font-display italic text-5xl" style="color:var(--green)"><?=esc($brideName)?></h1><p class="mt-8"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><div class="wreath inline-block p-4"><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 rounded-full object-cover"></div><?php endif; ?><h3 class="font-display italic text-2xl mt-4" style="color:var(--green)"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><div class="wreath inline-block p-4"><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 rounded-full object-cover"></div><?php endif; ?><h3 class="font-display italic text-2xl mt-4" style="color:var(--green)"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center" style="background:linear-gradient(180deg,#fafdf7,#f0f7e8)"><h2 class="font-display italic text-4xl mb-12" style="color:var(--green)">🌿 Wedding Events 🌿</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white border border-[var(--green)]/20 rounded-lg"><h3 class="font-display"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl font-medium" style="color:var(--green)"><?=esc($e['time']??'')?></p><p class="text-sm text-gray-500 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display italic text-4xl mb-8" style="color:var(--green)">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[var(--green)]/30 rounded-lg" required><select name="status" class="w-full p-4 border border-[var(--green)]/30 rounded-lg"><option value="attending">Yes</option><option value="not_attending">No</option></select><button class="w-full p-4 text-white rounded-lg" style="background:var(--green)">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display italic text-xl" style="color:var(--green)"><?=esc($groomName)?> 🌿 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
