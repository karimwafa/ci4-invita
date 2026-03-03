<?php
require_once '/var/www/undangan-ci4/app/Libraries/TemplateConceptService.php';

use App\Libraries\TemplateConceptService;

// Mock the App namespace autoloading if needed, or just extract the array manually
// Since we can't easily bootstrap CI4 in this standalone script without effort, 
// I'll regex extract the URLs from the file content I just read.

$content = file_get_contents('/var/www/undangan-ci4/app/Libraries/TemplateConceptService.php');
preg_match_all("/'thumbnail' => '(.*?)'/", $content, $matches);

$urls = $matches[1];
$mh = curl_multi_init();
$handles = [];

foreach ($urls as $i => $url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_multi_add_handle($mh, $ch);
    $handles[$i] = ['url' => $url, 'ch' => $ch];
}

$running = null;
do {
    curl_multi_exec($mh, $running);
} while ($running);

echo "Checking " . count($urls) . " thumbnails...\n";
$broken = 0;

foreach ($handles as $h) {
    $code = curl_getinfo($h['ch'], CURLINFO_HTTP_CODE);
    if ($code != 200) {
        echo "[BROKEN] {$code} - {$h['url']}\n";
        $broken++;
    } else {
        // echo "[OK] {$h['url']}\n";
    }
    curl_multi_remove_handle($mh, $h['ch']);
    curl_close($h['ch']);
}
curl_multi_close($mh);

echo "Done. Found {$broken} broken links.\n";
