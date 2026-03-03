<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'burgundy');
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
    <link href="https://fonts.googleapis.com/css2?family=Rozha+One&family=Hind:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--gold:#d4af37;--maroon:#800020}body{font-family:'Hind',sans-serif;background:#fdf8f0}.font-display{font-family:'Rozha One',serif}.mandala{background-image:url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='50' cy='50' r='40' fill='none' stroke='%23d4af37' stroke-width='0.5' opacity='0.2'/%3E%3Ccircle cx='50' cy='50' r='30' fill='none' stroke='%23800020' stroke-width='0.5' opacity='0.2'/%3E%3Ccircle cx='50' cy='50' r='20' fill='none' stroke='%23d4af37' stroke-width='0.5' opacity='0.2'/%3E%3C/svg%3E")}</style>
</head>
<body class="mandala">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="border-4 border-[var(--gold)] p-12 max-w-lg bg-white/90">
        <p class="text-sm text-[var(--maroon)]">॥ शुभ विवाह ॥</p>
        <div class="my-6 text-4xl text-[var(--gold)]">🕉</div>
        <h1 class="font-display text-4xl text-[var(--maroon)]"><?=esc($groomName)?></h1>
        <p class="text-2xl my-4 text-[var(--gold)]">weds</p>
        <h1 class="font-display text-4xl text-[var(--maroon)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6 bg-[var(--maroon)]"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center text-white">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-2xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-3xl text-[var(--maroon)] mb-12">Wedding Ceremonies</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 border-2 border-[var(--gold)]"><h3 class="font-display text-xl text-[var(--maroon)]"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--gold)]"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 bg-[var(--maroon)]/10"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-3xl text-[var(--maroon)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--gold)]" required><select name="status" class="w-full p-4 border-2 border-[var(--gold)]"><option value="attending">Attending</option><option value="not_attending">Not Attending</option></select><button class="w-full p-4 bg-[var(--maroon)] text-[var(--gold)]">Send</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-xl text-[var(--maroon)]"><?=esc($groomName)?> 🕉 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
