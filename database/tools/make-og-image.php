<?php

// Génère l'image de partage provisoire public/images/og-default.jpg (1200×630).
// À remplacer par une vraie photo + logo dès réception. Usage : php database/tools/make-og-image.php
$w = 1200;
$h = 630;
$img = imagecreatetruecolor($w, $h);
// Dégradé crème → rose pâle
for ($y = 0; $y < $h; $y++) {
    $t = $y / $h;
    $c = imagecolorallocate($img, (int) (253 - 6 * $t), (int) (248 - 22 * $t), (int) (243 - 12 * $t));
    imageline($img, 0, $y, $w, $y, $c);
}
$brand = imagecolorallocate($img, 192, 42, 101);
$cocoa = imagecolorallocate($img, 59, 42, 36);
$soft = imagecolorallocate($img, 232, 160, 189);
imagefilledellipse($img, 1080, 90, 360, 360, $soft);
imagefilledellipse($img, 110, 590, 280, 280, $soft);

$fontDir = getenv('WINDIR') ? getenv('WINDIR').'/Fonts/' : '/usr/share/fonts/truetype/dejavu/';
$serif = is_file($fontDir.'georgia.ttf') ? $fontDir.'georgia.ttf' : $fontDir.'DejaVuSerif.ttf';
$sans = is_file($fontDir.'segoeui.ttf') ? $fontDir.'segoeui.ttf' : $fontDir.'DejaVuSans.ttf';

$center = function (string $text, string $font, int $size, int $y, int $color) use ($img, $w) {
    $box = imagettfbbox($size, 0, $font, $text);
    imagettftext($img, $size, 0, (int) (($w - ($box[2] - $box[0])) / 2), $y, $color, $font, $text);
};
$center('Les Délices', $serif, 84, 280, $brand);
$center('D E   C H E L L A', $sans, 26, 340, $cocoa);
$center('Gâteaux sur mesure · Viennoiseries · Traiteur', $sans, 30, 440, $cocoa);
$center('Akassato · Commande en ligne, retrait ou livraison', $sans, 24, 495, $brand);

imagejpeg($img, __DIR__.'/../../public/images/og-default.jpg', 85);
echo "OK\n";
