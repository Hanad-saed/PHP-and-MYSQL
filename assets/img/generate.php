<?php
// assets/img/default.png — Create a placeholder
// Run this once to generate a default avatar
$img = imagecreatetruecolor(100, 100);
$bg = imagecolorallocate($img, 26, 58, 107);
$fg = imagecolorallocate($img, 240, 192, 48);
imagefill($img, 0, 0, $bg);
imagestring($img, 5, 35, 38, '?', $fg);
imagepng($img, __DIR__ . '/default.png');
imagedestroy($img);
echo "Default image created!";
?>
