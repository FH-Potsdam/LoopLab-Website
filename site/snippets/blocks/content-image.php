<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/content.css');
// $assetManager->add('js', 'assets/js/blocks/FILE.css');
$backgroundColor = $backgroundColor ?? $block->backgroundColor() ?? 'transparent';
$imageFile = $imageFile ?? ($block->image()->isNotEmpty() ? $block->image()->toFiles()->first() : null);
$imagePosition = $imagePosition ?? $block->imagePosition()->value();
$sectionLabel = $sectionLabel ?? $block->sectionLabel();
$headline = $headline ?? $block->headline()->kti();
$description = $description ?? $block->description()->kti();
$toggleButton = $toggleButton ?? $block->toggleButton()->bool();
$buttonLink = $buttonLink ?? $block->buttonLink()->url()->toUrl();
$buttonLabel = $buttonLabel ?? $block->buttonLabel();
?>

<section style="background-color: <?= $backgroundColor ?>" class="content-two-columns">
	<div class="grid">
		<?php $bg = trim((string) $backgroundColor);
		$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
		?>
		<div class="two-columns <?= esc($onDark, 'attr') ?>">
			<div class="content <?= esc($onDark, 'attr') ?>">
				<?php if ($imagePosition === 'left' && $imageFile) : ?>
					<div class="half-image column">
						<?php snippet('molecules/image', ['image' => $imageFile]) ?>
					</div>
				<?php endif ?>
				<div class="column">
					<div class="single-column">
						<p class="section-label <?= esc($onDark, 'attr') ?>"><?= $sectionLabel ?></p>
						<h2 class="h2 <?= esc($onDark, 'attr') ?>"><?= $headline ?></h2>
						<p class="p2"><?= $description ?></p>
					</div>
					<?php if ($toggleButton) : ?>
						<?php snippet('button', [
							'kind' => 'primary',
							'onDark' => $onDark,
							'link' => $buttonLink,
							'label' => $buttonLabel,
						]) ?>
					<?php endif ?>
				</div>
				<?php if ($imagePosition === 'right' && $imageFile) : ?>
					<div class="half-image column">
						<?php snippet('molecules/image', ['image' => $imageFile]) ?>
					</div>
				<?php endif ?>
			</div>
		</div>
	</div>
</section>