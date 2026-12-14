<?php
$assetManager->add('css', 'assets/css/molecules/image-carousel.css', ['async' => false]);
$assetManager->add('css', 'https://cdn.jsdelivr.net/npm/fluid-marquee@1.2.0/dist/fluid-marquee.min.css', ['async' => false]);
$assetManager->add('js', 'https://cdn.jsdelivr.net/npm/fluid-marquee@1.2.0/dist/fluid-marquee.min.js');
$images = $images ?? [];
$speed = $speed ?? '96';
?>

<div class="fluid-marquee" data-fluid-marquee-infinite data-fluid-marquee-speed="<?= $speed ?>">
	<?php $visibleIndex = 0; ?>
	<?php foreach ($images as $image) : ?>
		<?php if (!$image || !method_exists($image, 'url')) continue; ?>
		<?php $class = 'fluid-marquee-item ' . (($visibleIndex % 2 === 0) ? 'ratio-4-3' : 'ratio-1-1') ?>
		<?php snippet('molecules/image', ['image' => $image, 'class' => $class, 'sizes' =>  '(max-width: 768px) 220px, 314px']) ?>
		<?php $visibleIndex++; ?>
	<?php endforeach ?>
</div>