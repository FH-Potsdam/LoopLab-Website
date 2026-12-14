<?php
$assetManager->add('css', 'assets/css/blocks/slider.css');
$assetManager->add('js', 'assets/js/blocks/slider.js');

$onDark = $onDark ?? false;

$total = $total ?? 0;
$prevLabel = $prevLabel ?? 'Nach links';
$nextLabel = $nextLabel ?? 'Nach rechts';
?>

<div class="slide-track">
	<div class="cards">
		<?= $slot ?>
	</div>
</div>
<div class="slider-controls <?= $onDark ? "onDark" : "" ?>">
	<?php snippet('icon-button', [
		'hierarchy' => 'primary',
		'size' => '36',
		'icon' => 'arrow',
		'iconAlt' => $prevLabel,
		'class' => 'js-slider-prev',
		'onDark' => $onDark ? "mode-dark" : ""
	]); ?>
	<?php snippet('icon-button', [
		'hierarchy' => 'primary',
		'size' => '36',
		'icon' => 'arrow',
		'iconAlt' => $nextLabel,
		'class' => 'js-slider-next',
		'onDark' => $onDark ? "mode-dark" : ""
	]); ?>
	<div class="slider-dots" data-slider-dots></div>
	<p class="slider-counter" data-slider-counter><b>1</b> / <span><?= $total ?></span></p>
</div>