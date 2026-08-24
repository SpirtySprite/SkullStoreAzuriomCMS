<?php

/*
 * Builds the hero plate from a Minecraft screenshot.
 *
 * Crops off the held-item foreground at the bottom and the player model plus
 * the "right-click for discord" HUD text on the left, leaving the plaza, the
 * pagoda and the game-mode holograms. Output is a wide cinematic band that
 * sits behind the hero copy.
 */

$src = $argv[1] ?? null;
$outDir = __DIR__.'/resources/themes/skullclub/assets/img';

if ($src === null || ! is_file($src)) {
    fwrite(STDERR, "usage: php make_hero.php <source.png>\n");
    exit(1);
}

$image = imagecreatefrompng($src);
$srcW = imagesx($image);
$srcH = imagesy($image);

echo "source: {$srcW}x{$srcH}\n";

// Crop window, tuned to this screenshot.
$cropX = 430;
$cropY = 0;
$cropW = 1490;
$cropH = 730;

$crop = imagecrop($image, ['x' => $cropX, 'y' => $cropY, 'width' => $cropW, 'height' => $cropH]);
imagedestroy($image);

if ($crop === false) {
    fwrite(STDERR, "crop failed\n");
    exit(1);
}

if (! is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}

// Full-width plate for desktop.
$wide = imagescale($crop, 1600, -1, IMG_BICUBIC);
imagejpeg($wide, $outDir.'/hub.jpg', 84);
echo "wrote hub.jpg ".imagesx($wide)."x".imagesy($wide)." ".round(filesize($outDir.'/hub.jpg') / 1024)."KB\n";

// Narrow plate for phones - less bytes, and cover-cropping a 1600px file on a
// 375px screen throws most of it away anyway.
$small = imagescale($crop, 820, -1, IMG_BICUBIC);
imagejpeg($small, $outDir.'/hub-sm.jpg', 82);
echo "wrote hub-sm.jpg ".imagesx($small)."x".imagesy($small)." ".round(filesize($outDir.'/hub-sm.jpg') / 1024)."KB\n";

imagedestroy($crop);
imagedestroy($wide);
imagedestroy($small);

echo "done\n";
