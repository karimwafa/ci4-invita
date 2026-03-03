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
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Cabin:wght@400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--green:#2d5a27}body{font-family:'Cabin',sans-serif;background:#1a2e1a;color:#e8f0e8}.font-display{font-family:'Permanent Marker',cursive}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative">
    <div class="absolute bottom-0 left-0 right-0 h-48" style="background:url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1440 320\"><path fill=\"%232d5a27\" fill-opacity=\"0.3\" d=\"M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,256C960,245,1056,203,1152,181.3C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z\"></path></svg>')"></div>
    <div><p class="text-sm tracking-[0.3em] opacity-70">WEDDING IN THE WOODS</p><h1 class="font-display text-5xl md:text-7xl mt-8"><?=esc($groomName)?></h1><p class="text-3xl my-4">🌲</p><h1 class="font-display text-5xl md:text-7xl"><?=esc($brideName)?></h1><p class="mt-8"><?=esc($settings['main_date']??'')?></p></div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--green)]"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-[var(--green)]"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-4xl mb-12">🌲 Events 🌲</h2><div class="max-w-2xl mx-auto space-y-6"><?php foreach($events as $e): ?><div class="p-8 bg-[var(--green)]/30 rounded-lg"><h3 class="font-display text-xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm opacity-70"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto"><h2 class="font-display text-4xl text-center mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-[var(--green)]/20 border border-[var(--green)] rounded" required><select name="status" class="w-full p-4 bg-[var(--green)]/20 border border-[var(--green)] rounded"><option value="attending">Yes</option><option value="not_attending">No</option></select><button class="w-full p-4 bg-[var(--green)] rounded font-bold">Send 🌲</button></form></div></section>
<footer class="py-8 text-center opacity-70"><p><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
