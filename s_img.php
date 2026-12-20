<?php
header('Content-Type: image/svg+xml');
$content = file_get_contents('https://app.goodpickborg.com/K_img_test.php');
$svg_file = fopen('image_kk.svg','w+');
fputs($svg_file,$content);
fclose($svg_file);