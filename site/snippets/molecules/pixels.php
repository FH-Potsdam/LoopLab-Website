<?php
$assetManager->add('css', 'assets/css/molecules/pixels.css', ['async' => false]);
$assetManager->add('js', 'assets/js/molecules/pixels.js');
?>
<canvas data-noise-grid width="48" height="128" class="<?= $class ?? '' ?>"></canvas>