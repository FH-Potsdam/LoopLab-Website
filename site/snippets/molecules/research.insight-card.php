<?php
$assetManager->add('css', 'assets/css/molecules/research.insight-card.css');
$insight = $insight;
$image = $image ?? null;
?>

<a href="<?= $insight->url() ?>" class="insight-card" target="<?= get_link_target($insight->url(), $site->url()) ?>">
	<div class="content">
		<div class="title-subline">

			<p class="title"><?= $insight->title() ?></p>

			<?php
			$tags = [];
			$subtitle = $insight->subtitle();
			if ($subtitle && strlen($subtitle) > 0) {
				array_push($tags, $subtitle);
			};
			$readingDuration = $insight->readingDuration();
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
		</div>

		<p class="p3"><?= $insight->description() ?></p>
		<?php snippet('icon-button', [
			'hierarchy' => 'primary',
			'size' => '36',
			'icon' => 'chevron',
			'iconAlt' => "Insight Öffnen",
		]); ?>

	</div>

	<?php if ($image) : ?>
		<?php snippet('molecules/image', ['image' => $insight->heroImage()->toFile()]) ?>
	<?php endif ?>
</a>