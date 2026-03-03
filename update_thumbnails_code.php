<?php
$file = '/var/www/undangan-ci4/app/Libraries/TemplateConceptService.php';
$content = file_get_contents($file);

// Replace the placeholder I just added 
$content = str_replace(
    "<?php\n// This is a placeholder to satisfy the tool requirement, but I will actually use a run_command + php script approach to do the massive update cleanly.\n// Wait, I can't leave this empty if I call the tool.\n// I will abort this tool call and switch to run_command.",
    "<?php",
    $content
);

// Regex replacement
// Pattern: 'key' => [ ... 'thumbnail' => 'https://...' ]
// We want to replace the thumbnail value with '/assets/images/templates/key.jpg'
// The key is captured in group 1
$newContent = preg_replace_callback(
    "/'(\w+)'\s*=>\s*\[(.*?)'thumbnail'\s*=>\s*'(.*?)'(.*?)\]/s",
    function ($matches) {
        $key = $matches[1];
        $body = $matches[2];
        $tail = $matches[4];
        $newPath = "/assets/images/templates/{$key}.jpg";
        return "'$key' => [{$body}'thumbnail' => '{$newPath}'{$tail}]";
    },
    $content
);

if ($newContent) {
    file_put_contents($file, $newContent);
    echo "Successfully updated TemplateConceptService.php paths.\n";
} else {
    echo "Regex failed or no changes needed.\n";
}
