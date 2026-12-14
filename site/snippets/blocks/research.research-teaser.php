<?php
$assetManager->add('css', 'assets/css/blocks/research-teaser.css');

$is_block = isset($block) && $block->type() !== "";

$research = [];

if ($is_block) {
	$research = $block->featuredResearch()->toPages();
} else {
	$research = $page->parent()->parent()->children()->template("publications")->children();
}

$pixels = $is_block ? $block->pixels()->toStructure() : [];

?>

<section style="background-color: <?= isset($block) && $block->type() !== "" ? $block->backgroundColor() : "var(--background-background-primary)" ?>" class="research-teaser">
	<?= pixels($pixels) ?>
	<div class="grid">
		<?php if (!$is_block) : ?>
			<h2 class="h2">Publikationen</h2>
		<?php endif ?>
		<?php if (count($research) > 0) : ?>
			<div class="slider" data-slider>
				<?php snippet(
					'molecules/slider',
					[
						'total' => count($research),
						'onDark' => $block->backgroundColor() == "#073b35"
					],
					slots: true,
				) ?>
				<?php foreach ($research as $research_uid) : ?>
					<?php $researchItem = $pages->find($research_uid)  ?>
					<?php if ($researchItem) : ?>
						<?php snippet('molecules/research-card', [
							'type' => $researchItem->intendedTemplate()->name(),
							'variant' => 'teaser',
							'headline' => $researchItem->title(),
							'subtitle' => $researchItem->subtitle(),
							'readingDuration' => $researchItem->readingDuration(),
							'date' => $researchItem->date(),
							'url' => $researchItem->intendedTemplate()->name() === "insight" ? $researchItem->url() : $researchItem->content()->get('url'),
						]) ?>
					<?php endif ?>

				<?php endforeach ?>
				<?php endsnippet() ?>
			</div>
		<?php endif ?>
	</div>
</section>