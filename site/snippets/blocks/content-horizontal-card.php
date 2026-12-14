<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/content.css', ['async' => false]);
// $assetManager->add('js', 'assets/js/blocks/FILE.css');
$backgroundColor = $block->backgroundColor() ?? 'transparent';
$sectionLabel = $sectionLabel ?? $block->sectionLabel();
$headline = $headline ?? $block->headline()->kti();
$description = $description ?? $block->description()->kti();
$toggleLink = $toggleLink ?? $block->toggleLink()->bool();
$link = $link ?? $block->link()->url()->toUrl();
$linkLabel = $linkLabel ?? $block->linkLabel();
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="content-horizontal-card">
	<?= pixels($block->pixels()->toStructure()) ?>

	<div class="grid">
		<div class="horizontal-card">
			<p class="section-label"><?= $sectionLabel ?></p>
			<div class="content">
				<div class="column">
					<h2 class="h2"><?= $headline ?></h2>
				</div>
				<div class="column">
					<p class="p2"><?= $description ?></p>
					<?php if ($toggleLink) : ?>
						<?php snippet('button', [
							'kind' => 'link',
							'link' => $link,
							'label' => $linkLabel,
						]) ?>
					<?php endif ?>
				</div>
			</div>
		</div>
</section>