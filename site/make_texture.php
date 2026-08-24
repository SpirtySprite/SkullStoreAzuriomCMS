<?php

/*
 * Builds the tiling block texture used behind the page.
 *
 * Minecraft terrain is a cubic grid, so the backdrop is one too: 32px cells
 * with a slightly darker seam between them and a small random shade shift per
 * cell so it does not read as graph paper. Seamless by construction, since the
 * cell size divides the tile exactly.
 *
 * The shade jitter uses a fixed seed, so re-running produces the same file
 * rather than a slightly different one every deploy.
 */

$outDir = __DIR__.'/resources/themes/skullclub/assets/img';
$tile = 128;   // tile size, 4 cells across
$cell = 32;    // block size
$seed = 20260824;

if (! is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}

mt_srand($seed);

$image = imagecreatetruecolor($tile, $tile);
imagealphablending($image, false);
imagesavealpha($image, true);

// Base is a touch above the page ground so the blocks are visible at low
// opacity without lifting the whole page.
$baseR = 16;
$baseG = 26;
$baseB = 48;

for ($y = 0; $y < $tile; $y += $cell) {
    for ($x = 0; $x < $tile; $x += $cell) {
        $shift = mt_rand(-6, 6);

        $colour = imagecolorallocatealpha(
            $image,
            max(0, min(255, $baseR + $shift)),
            max(0, min(255, $baseG + $shift)),
            max(0, min(255, $baseB + $shift)),
            0
        );

        imagefilledrectangle($image, $x, $y, $x + $cell - 1, $y + $cell - 1, $colour);
    }
}

// Seams. Drawn on the top and left edge of every cell so they wrap cleanly.
$seam = imagecolorallocatealpha($image, 6, 11, 24, 0);

for ($i = 0; $i < $tile; $i += $cell) {
    imageline($image, $i, 0, $i, $tile - 1, $seam);
    imageline($image, 0, $i, $tile - 1, $i, $seam);
}

imagepng($image, $outDir.'/blocks.png', 9);
imagedestroy($image);

echo 'wrote blocks.png '.$tile.'x'.$tile.' ('.$cell."px cells) ".round(filesize($outDir.'/blocks.png'))."B\n";
echo "done\n";
