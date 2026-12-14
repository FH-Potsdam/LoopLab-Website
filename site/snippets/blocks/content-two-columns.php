<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/content.css');
// $assetManager->add('js', 'assets/js/blocks/FILE.css');
$backgroundColor = $block->backgroundColor() ?? 'transparent';
$sectionLabel = $sectionLabel ?? $block->sectionLabel();
$headline = $headline ?? $block->headline()->kti();
$description = $description ?? $block->description()->kti();
$toggleLink = $toggleLink ?? $block->toggleLink()->bool();
$link = $link ?? $block->link()->url()->toUrl();
$linkLabel = $linkLabel ?? $block->linkLabel();
$toggleButton = $toggleButton ?? $block->toggleButton()->bool();
$buttonLink = $buttonLink ?? $block->buttonLink()->url()->toUrl();
$buttonLabel = $buttonLabel ?? $block->buttonLabel();
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="content-two-columns">
	<div class="grid">
		<?php $bg = trim((string) $block->backgroundColor());
		$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
		?>
		<div class="two-columns <?= esc($onDark, 'attr') ?>">
			<p class="section-label <?= esc($onDark, 'attr') ?>"><?= $sectionLabel ?></p>
			<div class="content <?= esc($onDark, 'attr') ?>">
				<div class="column">
					<h2 class="h2 <?= esc($onDark, 'attr') ?>"><?= $headline ?></h2>
				</div>
				<div class="column">
					<p class="p2 <?= esc($onDark, 'attr') ?>"><?= $description ?></p>
					<?php if ($toggleLink) : ?>
						<?php snippet('button', [
							'kind' => 'link',
							'onDark' => $onDark,
							'link' => $link,
							'label' => $linkLabel,
						]) ?>
					<?php endif ?>
					<?php if ($toggleButton) : ?>
						<?php snippet('button', [
							'kind' => 'primary',
							'onDark' => $onDark,
							'link' => $buttonLink,
							'label' => $buttonLabel,
						]) ?>
					<?php endif ?>
				</div>
			</div>
		</div>
</section>