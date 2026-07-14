<?php
/**
 * One-off: create WebP versions of the (already-resized) product PNGs for a big
 * extra size cut. Reads the current public/*.png, writes public/*.webp. The DB
 * image references are repointed to .webp separately (see tinker step).
 *
 * Run: php scripts/convert_product_images_webp.php
 */

$publicDir = __DIR__ . '/../public';
$quality = 82; // visually lossless for product photos

$targets = ['NEONEL.png', 'SETT.png', 'SETTAI.png', 'ZEON.png', 'KSANTE.png', '21.png', '15.png'];

foreach ($targets as $file) {
    $path = $publicDir . '/' . $file;
    if (!is_file($path)) {
        echo "SKIP (missing): $file\n";
        continue;
    }

    $src = imagecreatefrompng($path);
    if (!$src) {
        echo "SKIP (unreadable): $file\n";
        continue;
    }
    imagepalettetotruecolor($src);
    imagealphablending($src, true);
    imagesavealpha($src, true);

    $webpName = preg_replace('/\.png$/i', '.webp', $file);
    $webpPath = $publicDir . '/' . $webpName;

    imagewebp($src, $webpPath, $quality);
    imagedestroy($src);
    clearstatcache();

    printf(
        "%-14s %.2f MB (png) -> %s %.0f KB (webp)  (-%d%%)\n",
        $file, filesize($path) / 1048576,
        $webpName, filesize($webpPath) / 1024,
        (int) round((1 - filesize($webpPath) / filesize($path)) * 100)
    );
}

echo "Done.\n";
