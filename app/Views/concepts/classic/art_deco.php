<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'gold');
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
    <link href="https://fonts.googleapis.com/css2?family=Poiret+One&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root{
            --primary:<?=$theme['primary']?>;
            --gold:var(--primary);
            --black:#1a1a1a
        }
        body{font-family:'Lato',sans-serif;background:var(--black);color:#fff}
        .font-deco{font-family:'Poiret One',cursive}
        .deco-line{background:linear-gradient(90deg,transparent,var(--gold),transparent);height:1px}
        .deco-corner{border:2px solid var(--gold);position:relative}
        .deco-corner::before,.deco-corner::after{content:'';position:absolute;width:20px;height:20px;border:2px solid var(--gold)}
        .deco-corner::before{top:-5px;left:-5px;border-right:0;border-bottom:0}
        .deco-corner::after{bottom:-5px;right:-5px;border-left:0;border-top:0}
    </style>
</head>
<body class="min-h-screen border-[1rem] border-[#111]">
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="deco-corner p-12 max-w-lg w-full">
        <span class="font-deco text-2xl text-[var(--gold)]">THE WEDDING OF</span>
        <h1 class="font-deco text-6xl mt-8 text-white"><?=esc($groomName)?></h1>
        <div class="deco-line my-6"></div>
        <h1 class="font-deco text-6xl text-white"><?=esc($brideName)?></h1>
        <p class="mt-8 text-[var(--gold)] tracking-widest"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20 px-6"><div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="deco-corner p-6"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto grayscale border-2 border-[var(--gold)] p-1 object-cover"><?php endif; ?><h3 class="font-deco text-3xl mt-4 text-[var(--gold)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="deco-corner p-6"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto grayscale border-2 border-[var(--gold)] p-1 object-cover"><?php endif; ?><h3 class="font-deco text-3xl mt-4 text-[var(--gold)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 px-6 text-center"><h2 class="font-deco text-4xl text-[var(--gold)] mb-12">Program</h2><div class="max-w-2xl mx-auto space-y-8"><?php foreach($events as $e): ?><div class="border border-[var(--gold)]/30 p-6 bg-white/5"><h3 class="font-deco text-2xl text-white"><?=esc($e['title']??'')?></h3><p class="text-[var(--gold)] mt-2"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p><p class="text-sm text-gray-400 mt-1"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></section><?php endif; ?>
<section class="py-20 px-6"><div class="max-w-md mx-auto deco-corner p-8"><h2 class="font-deco text-3xl text-center text-[var(--gold)] mb-8">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-3 bg-transparent border border-[var(--gold)] text-white placeholder-gray-500" required><select name="status" class="w-full p-3 bg-transparent border border-[var(--gold)] text-white"><option value="attending" class="text-black">Accept</option><option value="not_attending" class="text-black">Decline</option></select><button class="w-full py-3 bg-[var(--gold)] text-black font-bold font-deco mt-4">SUBMIT</button></form></div></section>
<footer class="py-10 text-center"><div class="deco-line w-24 mx-auto mb-4"></div><p class="font-deco text-[var(--gold)]"><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
