<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/facts.css');
// $assetManager->add('js', 'assets/js/blocks/FILE.css');
$backgroundColor = $block->backgroundColor() ?? 'transparent';
$headline = $headline ?? $block->headline()->kti();
$fact = $fact ?? $block->fact()->toStructure();
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="content-facts">
	<?php $bg = trim((string) $block->backgroundColor());
	$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
	?>
	<div class="grid">
		<div class="horizontal-card">
			<h2 class="h2"><?= $headline ?></h2>
			<div class="content">
				<?php foreach ($fact as $fact) : ?>
					<?php $illustrationFile = $fact->illustration()->isNotEmpty() ? $fact->illustration()->toFiles()->first() : null ?>
					<div class="column">
						<?php if ($illustrationFile): snippet('molecules/image', ['image' => $illustrationFile, 'figure' => false]);
						endif ?>
						<div class="fact">
							<p class="p1"><?= $fact->title() ?></p>
							<p class="p2"><?= $fact->description() ?></p>
						</div>
					</div>
				<?php endforeach ?>
			</div>
		</div>
	</div>
</section>