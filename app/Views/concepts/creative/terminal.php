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
    <link href="https://fonts.googleapis.com/css2?family=Cutive+Mono&family=IBM+Plex+Mono:wght@300;400&display=swap" rel="stylesheet">
    <style>:root{--primary:<?=$theme['primary']?>}body{font-family:'IBM Plex Mono',monospace;background:#0d1117;color:#c9d1d9}.font-display{font-family:'Cutive Mono',monospace}.terminal{border:1px solid #30363d;background:#161b22;border-radius:8px}.prompt::before{content:'> ';color:#58a6ff}</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-2xl mx-auto terminal p-6">
    <div class="flex gap-2 mb-6"><div class="w-3 h-3 rounded-full bg-red-500"></div><div class="w-3 h-3 rounded-full bg-yellow-500"></div><div class="w-3 h-3 rounded-full bg-green-500"></div></div>
    <div class="space-y-2">
        <p class="text-green-400">$ cat wedding.txt</p>
        <p class="prompt">WEDDING INVITATION</p>
        <p class="prompt">========================</p>
        <p class="text-green-400">$ echo $GROOM</p>
        <p class="prompt text-2xl"><?=esc($groomName)?></p>
        <p class="text-green-400">$ echo $BRIDE</p>
        <p class="prompt text-2xl"><?=esc($brideName)?></p>
        <p class="text-green-400">$ date --wedding</p>
        <p class="prompt"><?=esc($settings['main_date']??'')?></p>
    </div>
</div>
<div class="max-w-2xl mx-auto terminal p-6 mt-6">
    <p class="text-green-400 mb-4">$ ls ./couple/</p>
    <div class="grid md:grid-cols-2 gap-6">
        <div class="text-center"><?php if(!empty($settings['groom_image'])): ?><img src="<?=esc($settings['groom_image'])?>" class="w-24 h-24 rounded mx-auto object-cover border border-green-500"><?php endif; ?><p class="mt-2 text-green-400"><?=esc($settings['groom_name']??'')?></p></div>
        <div class="text-center"><?php if(!empty($settings['bride_image'])): ?><img src="<?=esc($settings['bride_image'])?>" class="w-24 h-24 rounded mx-auto object-cover border border-green-500"><?php endif; ?><p class="mt-2 text-green-400"><?=esc($settings['bride_name']??'')?></p></div>
    </div>
</div>
<?php if(!empty($events)): ?>
<div class="max-w-2xl mx-auto terminal p-6 mt-6">
    <p class="text-green-400 mb-4">$ cat events.json</p>
    <pre class="text-sm"><?php foreach($events as $e): ?>{
  "event": "<?=esc($e['title']?? '')?>",
  "date": "<?=esc($e['date']?? '')?>",
  "time": "<?=esc($e['time']?? '')?>",
  "location": "<?=esc($e['location']?? '')?>"
}
<?php endforeach; ?></pre>
</div>
<?php endif; ?>
<div class="max-w-2xl mx-auto terminal p-6 mt-6">
    <p class="text-green-400 mb-4">$ ./rsvp.sh</p>
    <form action="/rsvp" method="POST" class="space-y-4">
        <input type="hidden" name="<?=csrf_token()?>" value="<?=csrf_hash()?>">
        <input type="hidden" name="wedding_id" value="<?=$wedding['id']?>">
        <div><label class="text-green-400">name=</label><input type="text" name="name" value="<?=esc($guest['name']??'')?>" class="bg-transparent border-b border-green-500 text-white w-48" required></div>
        <div><label class="text-green-400">attending=</label><select name="status" class="bg-transparent border-b border-green-500 text-white"><option value="attending">true</option><option value="not_attending">false</option></select></div>
        <button class="px-6 py-2 border border-green-500 text-green-500 hover:bg-green-500 hover:text-black">$ submit</button>
    </form>
</div>
<?= view('partials/audio_player') ?>
</body>
</html>
