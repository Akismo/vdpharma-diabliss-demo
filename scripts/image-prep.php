<?php

/**
 * Préparation des médias : conversion WebP, tailles responsives et recadrages
 * d'ingrédients réalisés uniquement à partir de la photo originale fournie.
 *
 * Usage : php scripts/image-prep.php
 */
$root = dirname(__DIR__);
$sourceDir = $root.'/docs/source-kit/assets';
$productDir = $root.'/public/images/products';
$ingredientDir = $root.'/public/images/ingredients';

foreach ([$productDir, $ingredientDir] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function loadWebp(string $path)
{
    $image = @imagecreatefromwebp($path);

    if (! $image) {
        throw new RuntimeException("Impossible de lire : {$path}");
    }

    return $image;
}

function exportWebp($image, string $destination, int $quality = 86): void
{
    imagewebp($image, $destination, $quality);
    imagedestroy($image);
    echo '  ✓ '.basename($destination).PHP_EOL;
}

/**
 * Redimensionne en conservant les proportions (pas de déformation).
 */
function resizeToWidth($source, int $targetWidth)
{
    $width = imagesx($source);
    $height = imagesy($source);

    if ($width <= $targetWidth) {
        return $source;
    }

    $targetHeight = (int) round($height * ($targetWidth / $width));
    $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
    imagealphablending($canvas, false);
    imagesavealpha($canvas, true);
    imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

    return $canvas;
}

/**
 * Recadrage carré centré sur une zone, avec agrandissement contrôlé.
 */
function cropSquare($source, int $x, int $y, int $w, int $h, int $size = 700)
{
    $canvas = imagecreatetruecolor($size, $size);
    $white = imagecolorallocate($canvas, 250, 249, 245);
    imagefill($canvas, 0, 0, $white);
    imagecopyresampled($canvas, $source, 0, 0, $x, $y, $size, $size, $w, $h);

    return $canvas;
}

$files = [
    'diabliss-500g-front-original.webp' => 'diabliss-500g-front',
    'diabliss-500g-rear-original.webp' => 'diabliss-500g-rear',
    'diabliss-200g-original-composition.webp' => 'diabliss-200g-composition',
    'diabliss-ingredients-original.webp' => 'diabliss-lifestyle-ingredients',
];

echo 'Images produits'.PHP_EOL;

foreach ($files as $source => $slug) {
    $path = $sourceDir.'/'.$source;

    if (! is_file($path)) {
        echo '  ! source absente : '.$source.PHP_EOL;

        continue;
    }

    $original = loadWebp($path);
    echo '  '.$slug.' ('.imagesx($original).'×'.imagesy($original).')'.PHP_EOL;

    foreach ([480, 800, 1200] as $width) {
        $variant = resizeToWidth($original, $width);
        exportWebp($variant, $productDir.'/'.$slug.'-'.$width.'.webp');
    }

    imagedestroy($original);
}

echo PHP_EOL.'Recadrages d’ingrédients (photo originale uniquement)'.PHP_EOL;

$ingredientsSourcePath = $sourceDir.'/diabliss-ingredients-original.webp';

if (is_file($ingredientsSourcePath)) {
    $photo = loadWebp($ingredientsSourcePath);
    $width = imagesx($photo);
    $height = imagesy($photo);

    // Coordonnées exprimées en ratio de l'image source (496 × 496 constaté).
    $crops = [
        'grenade' => [0.0, 0.255, 0.255, 0.34],
        'curcuma' => [0.435, 0.39, 0.24, 0.30],
        'gingembre' => [0.60, 0.435, 0.265, 0.31],
        'fenugrec' => [0.01, 0.60, 0.28, 0.20],
        'cannelle' => [0.34, 0.655, 0.24, 0.15],
        'poivre-noir' => [0.575, 0.60, 0.315, 0.20],
    ];

    foreach ($crops as $slug => [$rx, $ry, $rw, $rh]) {
        $x = (int) round($width * $rx);
        $y = (int) round($height * $ry);
        $w = (int) round($width * $rw);
        $h = (int) round($height * $rh);
        $crop = cropSquare($photo, $x, $y, $w, $h);
        exportWebp($crop, $ingredientDir.'/'.$slug.'.webp', 90);
    }

    imagedestroy($photo);
}

echo PHP_EOL.'Terminé.'.PHP_EOL;
