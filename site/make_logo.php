<?php

/*
 * Builds the SkullClub wordmark assets from the source PNG.
 *
 * Two sizes: one for the navbar, which loads on every page, and one for the
 * hero. Both are written at roughly 2x their display size so they stay crisp
 * on high density screens, and alpha is preserved throughout.
 */

$src = $argv[1] ?? null;
$outDir = __DIR__.'/resources/themes/skullclub/assets/img';

if ($src === null || ! is_file($src)) {
    fwrite(STDERR, "usage: php make_logo.php <source.png>\n");
    exit(1);
}

$source = imagecreatefrompng($src);
$srcW = imagesx($source);
$srcH = imagesy($source);

echo "source: {$srcW}x{$srcH}\n";

if (! is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}

/**
 * Resize preserving the alpha channel. imagescale alone flattens the edges of
 * a pixel-art wordmark, so the copy is done by hand with blending off.
 */
$resize = function ($image, int $width) use ($srcW, $srcH) {
    $height = (int) round($srcH * ($width / $srcW));

    $out = imagecreatetruecolor($width, $height);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
    imagecopyresampled($out, $image, 0, 0, 0, 0, $width, $height, $srcW, $srcH);

    return $out;
};

foreach (['logo.png' => 900, 'logo-nav.png' => 320] as $name => $width) {
    $image = $resize($source, $width);
    imagepng($image, $outDir.'/'.$name, 9);
    imagedestroy($image);

    echo "wrote {$name} {$width}px ".round(filesize($outDir.'/'.$name) / 1024)."KB\n";
}

imagedestroy($source);

echo "done\n";
