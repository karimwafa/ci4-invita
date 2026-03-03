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
    <link href="https://fonts.googleapis.com/css2?family=IM+Fell+English:ital@0;1&family=Crimson+Text&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--sepia:var(--primary)}body{font-family:'Crimson Text',serif;background:#f5f0e8;color:var(--sepia)}.font-display{font-family:'IM Fell English',serif}.aged{background-image:url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.05'/%3E%3C/svg%3E")}</style>
</head>
<body class="aged">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="border-8 border-double border-[var(--sepia)]/30 p-12 md:p-20 max-w-xl">
        <p class="text-sm uppercase tracking-[0.3em] text-[var(--sepia)]">Together with their families</p>
        <h1 class="font-display italic text-5xl md:text-6xl mt-8"><?=esc($groomName)?></h1>
        <p class="font-display text-3xl my-4 text-[var(--sepia)]">&</p>
        <h1 class="font-display italic text-5xl md:text-6xl"><?=esc($brideName)?></h1>
        <p class="mt-8 text-lg"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="border border-[var(--sepia)]/20 p-8"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover sepia-[.3]"><?php endif; ?><h3 class="font-display italic text-2xl mt-6"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm mt-2"><?=esc($settings['groom_child_order']??'')?></p></div>
    <div class="border border-[var(--sepia)]/20 p-8"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover sepia-[.3]"><?php endif; ?><h3 class="font-display italic text-2xl mt-6"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm mt-2"><?=esc($settings['bride_child_order']??'')?></p></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display italic text-4xl mb-12">Save the Date</h2><div class="max-w-2xl mx-auto space-y-8"><?php foreach($events as $e): ?><div class="p-8 border border-[var(--sepia)]/20"><h3 class="font-display text-xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl font-bold text-[var(--sepia)]"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto text-center"><h2 class="font-display italic text-4xl mb-8">R.S.V.P.</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Your Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-transparent border border-[var(--sepia)]/30" required><select name="status" class="w-full p-4 bg-transparent border border-[var(--sepia)]/30"><option value="attending">Joyfully Accept</option><option value="not_attending">Regretfully Decline</option></select><button class="w-full p-4 bg-[var(--sepia)] text-white">Send Response</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display italic text-xl"><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
