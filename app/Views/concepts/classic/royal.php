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
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: <?=$theme['primary']?>; 
            --gold: var(--primary); 
            --cream: #faf8f5; 
            --dark: #2c2418; 
        }
        body { font-family: 'Lato', sans-serif; background: var(--cream); color: var(--dark); }
        .font-display { font-family: 'Cinzel', serif; }
        .royal-border { border: 4px double var(--gold); padding: 20px; position: relative; }
        .royal-border::before { content: '👑'; position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: var(--cream); padding: 0 10px; color: var(--gold); }
    </style>
</head>
<body class="p-6 md:p-12">
<section class="min-h-screen flex items-center justify-center text-center">
    <div class="royal-border max-w-2xl w-full py-16">
        <p class="uppercase tracking-[0.3em] mb-4 text-sm">Wedding Invitation</p>
        <h1 class="font-display text-5xl md:text-7xl text-[var(--gold)]"><?=esc($groomName)?></h1>
        <p class="font-display text-3xl my-2">&</p>
        <h1 class="font-display text-5xl md:text-7xl text-[var(--gold)]"><?=esc($brideName)?></h1>
        <div class="my-8 w-16 h-1 bg-[var(--gold)] mx-auto"></div>
        <p class="text-xl"><?=esc($settings['main_date']??'')?></p>
    </div>
</section>
<section class="py-20"><div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 text-center">
    <div class="p-8 border border-[var(--gold)]/30 shadow-lg bg-white"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-32 h-32 mx-auto rounded-full object-cover border-4 border-[var(--gold)] mb-6"><?php endif; ?><h3 class="font-display text-2xl text-[var(--gold)]"><?=esc($settings['groom_name']??'')?></h3></div>
    <div class="p-8 border border-[var(--gold)]/30 shadow-lg bg-white"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-32 h-32 mx-auto rounded-full object-cover border-4 border-[var(--gold)] mb-6"><?php endif; ?><h3 class="font-display text-2xl text-[var(--gold)]"><?=esc($settings['bride_name']??'')?></h3></div>
</div></section>
<?php if(!empty($events)): ?><section class="py-20 bg-[var(--gold)]/5"><div class="max-w-3xl mx-auto text-center"><h2 class="font-display text-4xl mb-12 text-[var(--gold)]">Royal Events</h2><div class="space-y-8"><?php foreach($events as $e): ?><div class="bg-white p-6 border-l-4 border-[var(--gold)] shadow-sm text-left"><h3 class="font-display text-xl"><?=esc($e['title']??'')?></h3><div class="flex justify-between mt-2 text-sm text-gray-600"><span><?=esc($e['date']??'')?></span><span><?=esc($e['time']??'')?></span></div><p class="mt-2 text-sm opacity-80"><?=esc($e['location']??'')?></p></div><?php endforeach; ?></div></div></section><?php endif; ?>
<section class="py-20 text-center"><div class="max-w-md mx-auto royal-border"><h2 class="font-display text-3xl mb-8 text-[var(--gold)]">RSVP</h2><form action="/rsvp" method="POST" class="space-y-4"><input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>"><input type="hidden" name="wedding_id" value="<?=$wedding['id']?>"><input type="text" name="name" placeholder="Full Name" value="<?=esc($guest['name']??'')?>" class="w-full p-3 border-b-2 border-[var(--gold)] bg-transparent text-center focus:outline-none" required><select name="status" class="w-full p-3 border-b-2 border-[var(--gold)] bg-transparent text-center focus:outline-none"><option value="attending">Graciously Accept</option><option value="not_attending">Regretfully Decline</option></select><button class="w-full py-4 mt-4 bg-[var(--gold)] text-white font-display uppercase tracking-widest hover:opacity-90 transition">Confirm Attendance</button></form></div></section>
<footer class="py-12 text-center text-[var(--gold)]/60"><p class="font-display"><?=esc($groomName)?> & <?=esc($brideName)?></p></footer>
<?= view('partials/audio_player') ?>
</body>
</html>
