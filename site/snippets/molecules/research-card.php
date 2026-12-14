<?php

use Kirby\Uuid\Uuids;

$assetManager->add('css', 'assets/css/molecules/research-card.css');

// type: insight | publication
/**
 * Research Type
 * @var 'insight' | 'publication' $type
 */
$type = $type ?? 'insight';

/**
 * Card Variant
 * @var 'teaser' | 'highlight' | 'default' $variant
 */
$variant = $variant ?? 'teaser';

/**
 * Image is only available for Highlight Variants
 * @var ?string $image
 */
$image = $image ?? null;


/**
 * Headline of the research article and card
 * @var string $headline
 */
$headline = $headline ?? '';

/**
 * Subtitle or Tag.
 * Only available on Insights
 * @var ?string $subtitle
 */
$subtitle = $subtitle ?? null;

/**
 * Reading Duration.
 * Only available on Insights
 * @var ?string $readingDuration
 */
$readingDuration = $readingDuration ?? null;

/**
 * Publication Date (only the year).
 * Only available on Publications
 * @var ?string $date
 */
$date = $date ?? null;

/**
 * URL To the article
 * @var string $url
 */
$url = $url ?? '';

?>

<a class="research-card <?= $variant ?>" href="<?= $url ?>" target="<?= esc(get_link_target($url, $site->url()), 'attr') ?>">
	<?php
	$tags = [];
	?>
	<?php if ($type === "insight"): ?>
		<?php
		if ($subtitle && strlen($subtitle) > 0) {
			array_push($tags, $subtitle);
		};
		if ($readingDuration && strlen($readingDuration) > 0) {
			array_push($tags, $readingDuration . " Minuten");
		}
		?>
		<span class="type">Insights</span>
	<?php elseif ($type === "publication"): ?>
		<?php
		if ($date && strlen($date) > 0) {
			$dateArray = explode('-', $date);
			array_push($tags, reset($dateArray));
		};
		?>
		<span class="type">Publication</span>
	<?php endif ?>
	<div class="content">
		<div class="text">
			<h3><?= $headline ?></h3>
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
		<?php snippet('icon-button', [
			'hierarchy' => 'primary',
			'size' => '36',
			'icon' => $type === "insight" ? 'arrow' : 'external-link',
			'iconAlt' => "Insight Öffnen",
		]); ?>
	</div>

</a>