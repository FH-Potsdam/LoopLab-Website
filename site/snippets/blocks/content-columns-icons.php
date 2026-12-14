<?php
$assetManager->add('css', 'assets/css/blocks/columns-icons.css');
$backgroundColor = $block->backgroundColor() ?? 'transparent';
$headline = $headline ?? $block->headline()->kti();
$fact = $fact ?? $block->fact()->toStructure();
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="content-columns-icons">
	<?php $bg = trim((string) $block->backgroundColor());
	$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
	?>
	<div class="grid">
		<div class="content">
			<?php foreach ($fact as $fact) : ?>
				<?php $iconFile = $fact->icon()->isNotEmpty() ? $fact->icon()->toFiles()->first() : null ?>
				<div class="column">
					<?php if ($iconFile): snippet('molecules/image', ['image' => $iconFile, 'figure' => false]);
					endif ?>
					<div class="texts">
						<h2 class="h2"><?= $fact->title() ?></h2>
						<p class="p2"><?= $fact->description() ?></p>
					</div>
				</div>
			<?php endforeach ?>
		</div>
	</div>
</section>