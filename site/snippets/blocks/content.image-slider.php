<?php
$assetManager->add('css', 'assets/css/blocks/content.image-slider.css');

$block = $block ?? null;
if (!isset($block)) return;

$images = $block->images()->toStructure();
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="content-image-slider">
	<?= pixels($block->pixels()->toStructure()) ?>
	<div class="grid">
		<?php $bg = trim((string) $block->backgroundColor());
		$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
		?>
		<div class="content">
			<?php if ($block->sectionLabel()->exists()): ?>
				<p class="section-label <?= esc($onDark, 'attr') ?>"><?= $block->sectionLabel() ?></p>
			<?php endif ?>
			<h2 class="h2 <?= esc($onDark, 'attr') ?>"><?= $block->headline() ?></h2>
			<p class="p2 <?= esc($onDark, 'attr') ?>"><?= $block->description() ?></p>
		</div>

		<div class="images slider" data-slider>
			<?php snippet('molecules/slider', ['total' => count($images), 'onDark' => true], slots: true) ?>
			<?php foreach ($images as $image): ?>
				<div class="image-box">
					<?php snippet('molecules/image', ['image' => $image->image()->toFile(), 'class' => 'accordion-image']) ?>
					<p><?= $image->caption() ?></p>
				</div>
			<?php endforeach ?>
			<?php endsnippet() ?>
		</div>
	</div>
</section>