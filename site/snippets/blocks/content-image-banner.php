<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/content-image-banner.css');
// $assetManager->add('js', 'assets/js/blocks/FILE.css');
$backgroundColor = $block->backgroundColor() ?? 'transparent';
$image = $image ?? ($block->image()->isNotEmpty() ? $block->image() : '');
$imageAlt = $imageAlt ?? ($block->image()->isNotEmpty() ? $block->image() : '');
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="content-image-banner">
	<div class="grid">
		<?php $bg = trim((string) $block->backgroundColor());
		$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
		?>
		<div class="image-container <?= esc($onDark, 'attr') ?>">
			<?php if ($image) : ?>
				<?php foreach ($image->toFiles() as $imageFile) : ?>
					<?php snippet('molecules/image', ['image' => $imageFile]) ?>
				<?php endforeach ?>

			<?php endif ?>
		</div>
	</div>
	</div>
</section>