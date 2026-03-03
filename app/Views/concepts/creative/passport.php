<?php
if(!isset($theme)) $theme = \App\Libraries\ThemeColorService::get($settings['theme_color'] ?? 'navy');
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
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>;--navy:#1e3a5f}body{font-family:'Open Sans',sans-serif;background:#f0f4f8}.font-display{font-family:'Oswald',sans-serif}.passport{background:#1e3a5f;color:#d4af37}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-md mx-auto bg-[var(--navy)] rounded-lg overflow-hidden shadow-2xl">
    <div class="p-8 text-center text-[#d4af37]">
        <p class="text-sm tracking-[0.3em]">WEDDING PASSPORT</p>
        <div class="w-24 h-24 mx-auto my-6 rounded-full border-4 border-[#d4af37] flex items-center justify-center text-4xl">✈</div>
        <h1 class="font-display text-3xl"><?=esc(strtoupper($groomName))?></h1>
        <p class="text-xl my-2">&</p>
        <h1 class="font-display text-3xl"><?=esc(strtoupper($brideName))?></h1>
    </div>
    <div class="bg-white p-6">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-500">DATE</p><p class="font-bold"><?=esc($settings['main_date']??'')?></p></div>
            <div><p class="text-gray-500">STATUS</p><p class="font-bold text-green-600">VALID</p></div>
        </div>
        <div class="grid grid-cols-2 gap-4 mt-6">
            <div class="text-center"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-20 h-20 mx-auto object-cover"><?php endif; ?><p class="text-xs mt-2 font-bold"><?=esc($settings['groom_name']??'')?></p></div>
            <div class="text-center"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-20 h-20 mx-auto object-cover"><?php endif; ?><p class="text-xs mt-2 font-bold"><?=esc($settings['bride_name']??'')?></p></div>
        </div>
        <?php if(!empty($events)): ?>
        <div class="mt-6 pt-6 border-t">
            <p class="text-sm font-bold text-gray-500 mb-4">DESTINATIONS</p>
            <?php foreach($events as $e): ?>
            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-[var(--navy)] text-white rounded flex items-center justify-center">📍</div>
                <div><p class="font-bold"><?=esc($e['title']??'')?></p><p class="text-xs text-gray-500"><?=esc($e['date']??'')?> | <?=esc($e['time']??'')?></p></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="mt-6 pt-6 border-t">
            <p class="text-sm font-bold text-gray-500 mb-4">ENTRY VISA (RSVP)</p>
            <form action="/rsvp" method="POST" class="space-y-3">
                <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
                <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
                <input type="text" name="name" placeholder="Full Name" value="<?=esc($guest['name']??'')?>" class="w-full p-3 border-2 rounded" required>
                <select name="status" class="w-full p-3 border-2 rounded">
                    <option value="attending">✅ APPROVED</option>
                    <option value="not_attending">❌ DECLINED</option>
                </select>
                <button class="w-full p-3 bg-[var(--navy)] text-[#d4af37] rounded font-bold">STAMP PASSPORT</button>
            </form>
        </div>
    </div>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
