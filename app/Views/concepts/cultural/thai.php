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
    <link href="https://fonts.googleapis.com/css2?family=Beau+Rivage&family=Pattaya&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--gold:var(--primary)}body{font-family:'Pattaya',sans-serif;background:#1a0a0a;color:#fff}.font-display{font-family:'Beau Rivage',cursive}.thai-pattern{border:3px solid var(--gold);background:linear-gradient(45deg,transparent 49%,var(--gold) 49%,var(--gold) 51%,transparent 51%),linear-gradient(-45deg,transparent 49%,var(--gold) 49%,var(--gold) 51%,transparent 51%);background-size:20px 20px;background-position:-19px 0}</style>
</head>
<body>
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="border-4 border-[var(--gold)] p-12 max-w-lg bg-[#1a0a0a]">
        <p class="text-sm tracking-[0.3em] text-[var(--gold)]">การ์ดเชิญงานแต่งงาน</p>
        <div class="my-8 text-5xl text-[var(--gold)]">🙏</div>
        <h1 class="font-display text-5xl text-[var(--gold)]"><?=esc($groomName)?></h1>
        <p class="text-2xl my-4 text-[var(--gold)]">&</p>
        <h1 class="font-display text-5xl text-[var(--gold)]"><?=esc($brideName)?></h1>
        <p class="mt-8"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="border-2 border-[var(--gold)] p-8"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-3xl mt-6 text-[var(--gold)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="border-2 border-[var(--gold)] p-8"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto object-cover border-4 border-[var(--gold)]"><?php endif; ?><h3 class="font-display text-3xl mt-6 text-[var(--gold)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 bg-[var(--gold)] text-[#1a0a0a] text-center"><h2 class="font-display text-4xl mb-12">กำหนดการ</h2><div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8"><?php foreach($events as $e): ?><div class="p-8 bg-[#1a0a0a]/10 border-2 border-[#1a0a0a]"><h3 class="font-display text-2xl"><?=esc($e['title']??'')?></h3><p class="mt-4"><?=esc($e['date']??'')?></p><p class="text-2xl font-bold"><?=esc($e['time']??'')?></p><p class="text-sm mt-2"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto border-4 border-[var(--gold)] p-8"><h2 class="font-display text-3xl text-center text-[var(--gold)] mb-8">ตอบรับเชิญ</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="ชื่อ" value="<?=esc($guest['name']??'')?>" class="w-full p-4 bg-transparent border border-[var(--gold)] text-white" required><select name="status" class="w-full p-4 bg-transparent border border-[var(--gold)]"><option value="attending" class="text-black">เข้าร่วม</option><option value="not_attending" class="text-black">ไม่เข้าร่วม</option></select><button class="w-full p-4 bg-[var(--gold)] text-[#1a0a0a]">ส่ง</button></form></div></section>
<footer class="py-8 text-center"><p class="font-display text-2xl text-[var(--gold)]"><?=esc($groomName)?> 🙏 <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
