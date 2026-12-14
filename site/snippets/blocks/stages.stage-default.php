<?php

use Kirby\Cms\Structure;

$assetManager->add('css', 'assets/css/blocks/stage-default.css', ['async' => false]);

$source = isset($block) && $block->type() !== "" ? $block : $page;

$linklabel = $linklabel ?? $source->linklabel();
$link = $link ?? $source->link()->toUrl();
$headline = $headline ?? $source->headline()->kti();
$description = $description ?? $source->description()->kti();
$backgroundColor = $backgroundColor ?? $source->backgroundColor();

$pixels = Structure::factory([
	[
		'horizontal'         => 'left',
		'vertical'           => 'bottom',
		'show-mobile'        => 'true',
		'horizontal-mobile'  => 'left',
		'vertical-mobile'    => 'bottom',
	],
	[
		'horizontal'         => 'right',
		'vertical'           => 'bottom',
		'show-mobile'        => 'true',
		'horizontal-mobile'  => 'right',
		'vertical-mobile'    => 'bottom',
	],
]);

?>

<section style="background-color: <?= $backgroundColor ?>" class="stage-default">
	<?php $bg = trim((string) $backgroundColor);
	$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
	?>
	<?= pixels($pixels) ?>
	<div class="grid">
		<?php snippet('button', [
			'kind' => 'link',
			'onDark' => $onDark,
			'link' => $link,
			'label' => $linklabel,
			'icon' => 'arrow-small',
			'icon_position' => 'leading'
		]) ?>
		<h1 class="h1 <?= esc($onDark, 'attr') ?>">
			<?= $headline ?>
		</h1>
		<p class="p2 <?= esc($onDark, 'attr') ?>">
			<?= $description ?>
		</p>
	</div>
</section>