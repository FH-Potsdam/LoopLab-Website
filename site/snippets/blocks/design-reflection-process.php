<?php
$assetManager->add('css', 'assets/css/blocks/design-reflection-process.css');
$assetManager->add('js', 'assets/js/blocks/design-reflection-process.js');

$sectionLabel = $sectionLabel ?? $block->sectionLabel();
$headline = $headline ?? $block->headline()->kti();

$stepsField = $block->steps()->isNotEmpty() ? $block->steps() : $block->step();
$steps = ($steps ?? $stepsField)->toStructure();

$stepItems = [];

foreach ($steps as $step) {
	$illustration = $step->illustration()->toFiles()->first();

	$stepItems[] = [
		'title' => $step->title()->value(),
		'description' => (string) $step->description()->kt(),
		'color' => $step->color()->value(),
		'illustration' => $illustration,
		'caption' => $step->caption()->value(),
	];
}

$stepCount = count($stepItems);
$blockId = 'design-reflection-process-' . $block->id();
?>
<section class="design-reflection-process" data-design-reflection-process>
	<div class="grid">
		<div class="headline-group">
			<p class="section-label"><?= $sectionLabel ?></p>
			<h2 class="h2"><?= $headline ?></h2>
		</div>
		<div class="image-container">
			<?php foreach ($stepItems as $index => $stepItem): ?>
				<figure class="step-image" data-step-image-panel="<?= $index + 1 ?>">
					<?php if ($stepItem['illustration']): ?>
						<?php snippet('molecules/image', ['image' => $stepItem['illustration']]) ?>
					<?php endif ?>
					<?php if (!empty($stepItem['caption'])): ?>
						<p><?= $stepItem['caption'] ?></p>
					<?php endif ?>
				</figure>
			<?php endforeach ?>
		</div>
		<div class="pagination">
			<div class="slider" data-slider>
				<?php snippet('molecules/slider', ['total' => count($stepItems)], slots: true) ?>
				<?php foreach ($stepItems as $index => $stepItem) : ?>
					<?php
					$current = $index + 1;
					$previous = $current === 1 ? $stepCount : $current - 1;
					$next = $current === $stepCount ? 1 : $current + 1;
					?>
					<article class="pagination-step" data-step-panel="<?= $current ?>">
						<div class="pagination-card">
							<div class="pagination-card-header<?= $index > 0 ? ' onDark' : '' ?>" style="background: <?= esc($stepItem['color'], 'attr') ?>">
								<p>
									<?= $stepItem['title'] ?>
								</p>
								<?php if ($index > 0 && $index <= 4): ?>
									<?php snippet('icon', [
										'name' => sprintf('%02d', $index),
										'onDark' => 'onDark',
										'class' => 'step-icon'
									]) ?>
								<?php endif ?>
							</div>
							<div class="p2 pagination-card-content">
								<?= $stepItem['description'] ?>
							</div>
						</div>
					</article>
				<?php endforeach ?>
				<?php endsnippet() ?>
			</div>
		</div>
	</div>
</section>