<?php

use Kirby\Cms\Structure;

$assetManager->add('css', 'assets/css/blocks/stage-blog.css', ['async' => false]);

$source = isset($block) && $block->type() !== "" ? $block : $page;

$title = $title ?? $source->title();
$description = $description ?? $source->description()->kti();
$subtitle = $subtitle ?? $source->subtitle();
$readingDuration = $readingDuration ?? $source->readingDuration();
$image = $image ?? ($source->heroImage()->isNotEmpty() ? $source->heroImage()->toFile() : '');

$pixels = Structure::factory([
	[
		'horizontal'         => 'left',
		'vertical'           => 'bottom',
		'show-mobile'        => 'true',
		'horizontal-mobile'  => 'left',
		'vertical-mobile'    => 'bottom',
	],
]);

?>

<section class="stage-default">
	<?= pixels($pixels) ?>
	<div class="grid">
		<div class="content">
			<?php snippet('button', [
				'kind' => 'link',
				'onDark' => true,
				'link' => $page->parent()->url(),
				'label' => "Zurück zur Übersicht",
				'icon' => 'arrow-small',
				'icon_position' => 'leading'
			]) ?>
			<h1 class="h1">
				<?= $title ?>
			</h1>

			<?php
			$tags = [];
			if ($subtitle && strlen($subtitle) > 0) {
				array_push($tags, $subtitle);
			};
			if ($readingDuration && strlen($readingDuration) > 0) {
				array_push($tags, $readingDuration . " Minuten");
			}
			?>
			<div class="tags">
				<?php $last = end($tags) ?>
				<?php foreach ($tags as $tag) : ?>
					<span>
						<?= $tag ?>
					</span>
					<?php if ($tag !== $last): ?>
						<span class="divider"></span>
					<?php endif ?>
				<?php endforeach ?>
			</div>
			<p class="p2"><?= $description ?></p>

		</div>

		<?php snippet('molecules/image', ['image' => $image]) ?>
	</div>
</section>