<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'pastel_pink');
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
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@300;400&family=Zen+Maru+Gothic:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root{
            --primary:<?=$theme['primary']?>;
            --pink:var(--primary);
            --dark:#4a3636
        }
        body{font-family:'Zen Maru Gothic',sans-serif;background:linear-gradient(180deg,#fff5f7 0%,#fff 50%);color:var(--dark);min-height:100vh}
        .font-display{font-family:'Noto Serif JP',serif}
        .sakura{position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:0;background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 0C15 0 20 10 30 15C20 20 15 30 15 30C15 30 10 20 0 15C10 10 15 0 15 0Z' fill='%23ffc0cb' opacity='0.2'/%3E%3C/svg%3E");animation:drift 60s linear infinite}
        @keyframes drift{from{background-position:0 0}to{background-position:100% 100%}}
    </style>
</head>
<body class="relative">
<div class="sakura"></div>
<section class="min-h-screen flex items-center justify-center text-center px-6 relative z-10">
    <div class="bg-white/80 backdrop-blur-sm p-12 rounded-full shadow-xl border border-[var(--pink)]/30 w-[450px] h-[450px] flex flex-col justify-center items-center">
        <p class="text-sm tracking-widest text-[var(--pink)] mb-2">けっこん</p>
        <h1 class="font-display text-4xl mb-2"><?=esc($groomName)?></h1>
        <div class="text-[var(--pink)] text-2xl my-1">✿</div>
        <h1 class="font-display text-4xl mt-2"><?=esc($brideName)?></h1>
        <p class="mt-8 text-sm opacity-70"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6 relative z-10"><div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="bg-white/90 p-8 rounded-t-full border-b-4 border-[var(--pink)] shadow-sm"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto rounded-full object-cover border-2 border-[var(--pink)] mb-4"><?php endif; ?><h3 class="font-display text-xl"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="bg-white/90 p-8 rounded-t-full border-b-4 border-[var(--pink)] shadow-sm"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto rounded-full object-cover border-2 border-[var(--pink)] mb-4"><?php endif; ?><h3 class="font-display text-xl"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center relative z-10"><h2 class="font-display text-3xl text-[var(--pink)] mb-12">スケジュール</h2><div class="max-w-xl mx-auto space-y-6"><?php foreach($events as $e): ?><div class="bg-white/90 p-6 rounded-lg shadow-sm border-l-4 border-[var(--pink)] text-left"><h3 class="font-display text-lg font-bold"><?=esc($e['title']??'')?></h3><p class="text-sm text-gray-500 mt-1"><?=esc($e['date']??'')?> <?=esc($e['time']??'')?></p><p class="mt-2 text-[var(--pink)]"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6 relative z-10"><div class="max-w-md mx-auto text-center"><h2 class="font-display text-2xl mb-8 text-[var(--pink)]">RSVP</h2><form action="/rsvp" method="POST" class="bg-white/90 p-8 rounded-xl shadow-lg border-t-4 border-[var(--pink)] space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-3 border rounded focus:ring-1 focus:ring-[var(--pink)]" required><select name="status" class="w-full p-3 border rounded focus:ring-1 focus:ring-[var(--pink)]"><option value="attending">I will attend</option><option value="not_attending">I cannot attend</option></select><button class="w-full py-3 bg-[var(--pink)] text-white rounded font-bold hover:opacity-90">Send</button></form></div></section>
<footer class="py-8 text-center relative z-10"><p class="font-display text-[var(--pink)]"><?=esc($groomName)?> ✿ <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
