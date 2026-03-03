<?php
// Config
$targetDir = '/var/www/undangan-ci4/public/assets/images/templates/';
$fallbackImages = [
    'Modern' => 'https://images.unsplash.com/photo-1647470226248-f5bc88940243?auto=format&fit=crop&q=80&w=800',
    'Classic' => 'https://images.unsplash.com/photo-1705204466183-12a34188bd9b?auto=format&fit=crop&q=80&w=800',
    'Floral' => 'https://images.unsplash.com/photo-1647470226248-f5bc88940243?auto=format&fit=crop&q=80&w=800', // Pink envelope with flower
    'Rustic' => 'https://images.unsplash.com/photo-1705204466183-12a34188bd9b?auto=format&fit=crop&q=80&w=800', // Textured paper
    'Cultural' => 'https://images.unsplash.com/photo-1647470226248-f5bc88940243?auto=format&fit=crop&q=80&w=800', // Safe fallback
    'Creative' => 'https://images.unsplash.com/photo-1656104717095-9d062b0d4e8d?auto=format&fit=crop&q=80&w=800', // Newspaper style
];

// Re-read file to get concepts
$content = file_get_contents('/var/www/undangan-ci4/app/Libraries/TemplateConceptService.php');
// Regex to extract key, category, and thumbnail
preg_match_all("/'(\w+)' => \['name' => .*?, 'category' => '(.*?)'.*?'thumbnail' => '(.*?)'\]/", $content, $matches, PREG_SET_ORDER);

$mh = curl_multi_init();
$handles = [];

foreach ($matches as $match) {
    $key = $match[1];
    $category = $match[2];
    $url = $match[3];
    
    // Create a handle for each
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    curl_multi_add_handle($mh, $ch);
    $handles[$key] = [
        'ch' => $ch,
        'category' => $category,
        'original_url' => $url,
        'path' => $targetDir . $key . '.jpg'
    ];
}

$running = null;
do {
    curl_multi_exec($mh, $running);
} while ($running);

foreach ($handles as $key => $h) {
    $content = curl_multi_getcontent($h['ch']);
    $code = curl_getinfo($h['ch'], CURLINFO_HTTP_CODE);
    
    $success = false;
    if ($code == 200 && strlen($content) > 1000) {
        file_put_contents($h['path'], $content);
        echo "[OK] Downloaded $key\n";
        $success = true;
    } else {
        echo "[FAIL] $key (Status: $code) - Trying fallback...\n";
        // Try fallback
        $fallbackUrl = $fallbackImages[$h['category']] ?? $fallbackImages['Modern'];
        $fallbackContent = file_get_contents($fallbackUrl);
        if ($fallbackContent) {
            file_put_contents($h['path'], $fallbackContent);
            echo "[FIXED] Downloaded fallback for $key\n";
            $success = true;
        } else {
             echo "[CRITICAL] Could not download fallback for $key\n";
        }
    }
    
    curl_multi_remove_handle($mh, $h['ch']);
    curl_close($h['ch']);
}
curl_multi_close($mh);
echo "Download process complete.\n";
