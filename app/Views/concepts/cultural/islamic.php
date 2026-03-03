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
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--gold:#c9a227;--teal:var(--primary)}body{font-family:'Tajawal',sans-serif;background:#f8f6f0}.font-display{font-family:'Amiri',serif}.islamic-pattern{background-image:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M40 0L80 40L40 80L0 40z' fill='none' stroke='<?=str_replace('#','%23',$theme['primary'])?>' stroke-width='0.5' opacity='0.1'/%3E%3C/svg%3E")}</style>
</head>
<body class="islamic-pattern">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="bg-white/90 p-12 max-w-lg border-4 border-[var(--teal)]" style="border-image:repeating-linear-gradient(45deg,var(--teal),var(--teal) 10px,var(--gold) 10px,var(--gold) 20px) 4">
        <p class="text-sm tracking-[0.3em] text-[var(--teal)]">بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
        <div class="my-8 text-4xl text-[var(--gold)]">☪</div>
        <h1 class="font-display text-4xl text-[var(--teal)]"><?=esc($groomName)?></h1>
        <p class="text-2xl my-4 text-[var(--gold)]">&</p>
        <h1 class="font-display text-4xl text-[var(--teal)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-white p-8 border border-[var(--teal)]"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-2xl mt-6 text-[var(--teal)]"><?=esc($settings['groom_name']??'')?></h3><p class="text-sm"><?=esc($settings['groom_child_order']??'')?></p></div>
    <div class="bg-white p-8 border border-[var(--teal)]"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-2xl mt-6 text-[var(--teal)]"><?=esc($settings['bride_name']??'')?></h3><p class="text-sm"><?=esc($settings['bride_child_order']??'')?></p></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 bg-[var(--teal)] text-white text-center"><h2 class="font-display text-3xl mb-12">Rangkaian Acara</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-white/10"><h3 class="font-display text-xl text-[var(--gold)]"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-xl text-[var(--gold)]"><?=esc($e['time']??'')?></p><p class="text-sm opacity-80 mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto bg-white p-8 border border-[var(--teal)] text-center"><h2 class="font-display text-3xl text-[var(--teal)] mb-8">Konfirmasi Kehadiran</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Nama" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border border-[var(--teal)]" required><select name="status" class="w-full p-4 border border-[var(--teal)]"><option value="attending">Hadir</option><option value="not_attending">Tidak Hadir</option></select><button class="w-full p-4 bg-[var(--teal)] text-white">Kirim</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-xl text-[var(--teal)]"><?=esc($groomName)?> ☪ <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
