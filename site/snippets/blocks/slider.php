<?php
$cards = $block->cards()->toStructure();
?>

<section class="slider grid" data-slider>
	<?= pixels($block->pixels()->toStructure()) ?>
	<?php snippet('molecules/slider', ['total' => count($cards)], slots: true) ?>
	<?php foreach ($cards as $card): ?>
		<?php snippet('molecules/card', [
			'type' => 'partner',
			'title' => $card->title(),
			'image' => $card->image()->toFile(),
			'location' => $card->location(),
			'link' => $card->link()->toUrl()
		]) ?>
	<?php endforeach ?>
	<?php endsnippet() ?>
</section>