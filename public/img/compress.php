<?php
/**
 * Image compression script using PHP GD
 * Converts heavy JPG/PNG files to optimised WebP
 * Run once via CLI: php img/compress.php
 */

$images = [
    // [source, output_webp, max_width, quality]
    ['kon.jpg',        'kon.webp',       1600, 78],
    ['beach.jpg',      'beach.webp',     1600, 78],
    ['jan.jpg',        'jan.webp',       1600, 78],
    ['hero (1).webp',  'hero-1.webp',    1600, 80],
    ['hero (2).webp',  'hero-2.webp',    1600, 80],
    ['hero (3).webp',  'hero-3.webp',    1600, 80],
    ['konark.jpg',     'konark.webp',    1200, 80],
    ['puri.png',       'puri.webp',      1200, 82],
    ['chillika.png',   'chillika.webp',  1200, 82],
    ['konark.png',     'konark-x.webp',  1200, 82],
    ['toour.png',      'toour.webp',     1200, 82],
];

$dir = __DIR__ . '/';

foreach ($images as [$src, $out, $maxW, $q]) {
    $srcPath = $dir . $src;
    $outPath = $dir . $out;

    if (!file_exists($srcPath)) {
        echo "SKIP (not found): $src\n";
        continue;
    }

    // Load image
    $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
    switch ($ext) {
        case 'jpg': case 'jpeg': $img = imagecreatefromjpeg($srcPath); break;
        case 'png':  $img = imagecreatefrompng($srcPath); break;
        case 'webp': $img = imagecreatefromwebp($srcPath); break;
        default: echo "SKIP (unknown ext): $src\n"; continue 2;
    }

    if (!$img) { echo "FAIL (load): $src\n"; continue; }

    // Resize if wider than maxW
    $w = imagesx($img); $h = imagesy($img);
    if ($w > $maxW) {
        $newH = (int)round($h * $maxW / $w);
        $resized = imagecreatetruecolor($maxW, $newH);
        // Preserve transparency for PNG
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxW, $newH, $w, $h);
        imagedestroy($img);
        $img = $resized;
    }

    // Save as WebP
    $result = imagewebp($img, $outPath, $q);
    imagedestroy($img);

    $origKB  = (int)round(filesize($srcPath) / 1024);
    $newKB   = $result ? (int)round(filesize($outPath) / 1024) : 0;
    $saved   = $origKB > 0 ? round((1 - $newKB/$origKB) * 100) : 0;
    echo $result
        ? "OK  $src ({$origKB}KB) → $out ({$newKB}KB) saved {$saved}%\n"
        : "FAIL (write): $out\n";
}
echo "\nAll done.\n";
