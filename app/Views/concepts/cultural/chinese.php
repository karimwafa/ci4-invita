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
    <link href="https://fonts.googleapis.com/css2?family=Ma+Shan+Zheng&family=Noto+Sans+SC:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--red:#c41e3a;--gold:#d4af37}body{font-family:'Noto Sans SC',sans-serif;background:#fdf5f5}.font-display{font-family:'Ma Shan Zheng',cursive}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="border-8 border-double border-[var(--red)] p-12 max-w-lg bg-white relative">
        <div class="absolute top-4 left-4 text-4xl text-[var(--gold)]">囍</div>
        <div class="absolute top-4 right-4 text-4xl text-[var(--gold)]">囍</div>
        <p class="text-sm text-[var(--red)]">我们结婚啦</p>
        <h1 class="font-display text-6xl text-[var(--red)] mt-8"><?=esc($groomName)?></h1>
        <p class="text-3xl my-4 text-[var(--gold)]">❤</p>
        <h1 class="font-display text-6xl text-[var(--red)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6 bg-[var(--red)]"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center text-white">
    <div><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-40 h-40 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-3xl mt-6"><?=esc($settings['groom_name']??'')?></h3></div>
    <div><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-40 h-40 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-3xl mt-6"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-display text-4xl text-[var(--red)] mb-12">婚礼仪式</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 border-2 border-[var(--red)]"><h3 class="font-display text-2xl text-[var(--red)]"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--gold)] font-bold"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 bg-[var(--red)]/5"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-4xl text-[var(--red)] mb-8">回复</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="姓名" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border-2 border-[var(--red)]" required><select name="status" class="w-full p-4 border-2 border-[var(--red)]"><option value="attending">出席</option><option value="not_attending">無法出席</option></select><button class="w-full p-4 bg-[var(--red)] text-white">提交</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-3xl text-[var(--red)]"><?=esc($groomName)?> 囍 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
