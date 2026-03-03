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
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Raleway:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--gold:var(--primary)}body{font-family:'Raleway',sans-serif;background:#faf9f6}.font-display{font-family:'Alex Brush',cursive}.letterpress{border:1px solid #ddd;background:#fff;box-shadow:inset 0 0 30px rgba(0,0,0,0.05)}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-xl mx-auto letterpress p-8 md:p-12">
    <header class="text-center border-b pb-8">
        <p class="text-xs uppercase tracking-[0.4em] text-[var(--gold)]">Request the pleasure of your company</p>
    </header>
    <main class="py-12 text-center">
        <p class="italic text-gray-500 mb-8">at the marriage of</p>
        <h1 class="font-display text-6xl text-[var(--gold)]"><?=esc($groomName)?></h1>
        <p class="italic text-gray-500 my-4">and</p>
        <h1 class="font-display text-6xl text-[var(--gold)]"><?=esc($brideName)?></h1>
        <div class="my-12"><p class="text-lg"><?=esc($settings['main_date']??'')?></p></div>
        <?php if(!empty($events)): foreach($events as $e): ?>
        <div class="mb-8 pb-8 border-b border-gray-200 last:border-0"><h3 class="uppercase tracking-wider text-sm text-[var(--gold)]"><?=esc($e['title']??'')?></h3><p class="mt-2"><?=esc($e['time']??'')?></p><p class="text-sm text-gray-500"><?=esc($e['location']??'')?></p></div>
        <?php endforeach; endif; ?>
    </main>
    <footer class="border-t pt-8">
        <h3 class="text-center uppercase tracking-wider text-sm mb-6">Kindly Respond</h3>
        <form action="/rsvp" method="POST" class="space-y-4">
            <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
            <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
            <input type="text" name="name" placeholder="Name" value="<?=esc($guest['name']??'')?>" class="w-full p-4 border bg-transparent text-center" required>
            <div class="flex gap-4">
                <label class="flex-1 p-4 border text-center cursor-pointer hover:bg-[var(--gold)]/10"><input type="radio" name="status" value="attending" class="hidden" checked><span>Accept</span></label>
                <label class="flex-1 p-4 border text-center cursor-pointer hover:bg-gray-100"><input type="radio" name="status" value="not_attending" class="hidden"><span>Decline</span></label>
            </div>
            <button class="w-full p-4 bg-[var(--gold)] text-white">Send Response</button>
        </form>
    </footer>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
