<?php
/**
 * One-off: shrink the oversized 4000px product PNGs (13–18 MB each) down to a
 * web-friendly max dimension, overwriting them in public/. Originals are copied
 * to storage/original-product-images/ first so the print-res files are kept.
 *
 * Run: php scripts/optimize_product_images.php
 */

$publicDir = __DIR__ . '/../public';
$backupDir = __DIR__ . '/../storage/original-product-images';
$maxDim = 1400;

$targets = ['NEONEL.png', 'SETT.png', 'SETTAI.png', 'ZEON.png', 'KSANTE.png', '21.png', '15.png'];

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

foreach ($targets as $file) {
    $path = $publicDir . '/' . $file;
    if (!is_file($path)) {
        echo "SKIP (missing): $file\n";
        continue;
    }

    $beforeBytes = filesize($path);

    // Back up the original once (don't clobber an existing backup).
    $backupPath = $backupDir . '/' . $file;
    if (!is_file($backupPath)) {
        copy($path, $backupPath);
    }

    [$w, $h] = getimagesize($path);
    $src = imagecreatefrompng($path);
    if (!$src) {
        echo "SKIP (unreadable): $file\n";
        continue;
    }

    // Scale down only if larger than the cap; preserve aspect ratio.
    $scale = min(1, $maxDim / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));

    $dst = imagecreatetruecolor($nw, $nh);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

    imagepng($dst, $path, 9); // max zlib compression
    imagedestroy($src);
    imagedestroy($dst);
    clearstatcache();

    $afterBytes = filesize($path);
    printf(
        "%-14s %sx%s -> %sx%s   %.1f MB -> %.2f MB  (-%d%%)\n",
        $file, $w, $h, $nw, $nh,
        $beforeBytes / 1048576, $afterBytes / 1048576,
        (int) round((1 - $afterBytes / $beforeBytes) * 100)
    );
}

echo "Done. Originals backed up in storage/original-product-images/\n";
