<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/hero.css', ['async' => false]);
// $assetManager->add('js', 'assets/js/blocks/FILE.css');
$headline = $headline ?? $block->headline()->kti();
$description = $description ?? $block->description()->kti();
$showProjectByFHP = $showProjectByFHP ?? $block->showProjectByFHP()->bool();
$toggleButton = $toggleButton ?? $block->toggleButton()->bool();
$buttonLink = $buttonLink ?? $block->buttonLink()->toUrl();
$buttonLabel = $buttonLabel ?? $block->buttonLabel();
$imagesField = $block->images()->isNotEmpty() ? $block->images() : $block->image();
$images = $images ?? $imagesField->toFiles();
?>

<section class="stage-hero">
	<?= pixels($block->pixels()->toStructure()) ?>
	<div class="grid">
		<div class="headline-container">
			<h1 class="h1 onDark"><?= $headline ?></h1>
			<?php if ($showProjectByFHP) : ?>
				<p class="p3 by-fhp">
					<span>Ein Projekt der</span>
					<img src="assets/logos/FHP/FHP-brandmark-white.svg" alt="Fachhochschule Potsdam">
					<span>Fachhochschule Potsdam</span>
				</p>
			<?php endif ?>
		</div>
		<div class="description-container">
			<?php if ($description->isNotEmpty()) : ?>
				<p class="p1 onDark">
					<?= $description ?>
				</p>
			<?php endif ?>
			<?php if ($toggleButton) : ?>
				<?php snippet('button', [
					'kind' => 'primary',
					'onDark' => 'onDark',
					'link' => $buttonLink,
					'label' => $buttonLabel,
				]) ?>
			<?php endif ?>
		</div>
		<?php snippet('molecules/image-carousel', [
			'images' => $images,
			'speed' => $block->speed()->toInt() * 16
		]) ?>
	</div>
</section>