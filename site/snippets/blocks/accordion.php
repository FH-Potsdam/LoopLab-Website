<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add("css", "assets/css/blocks/accordion.css");
?>

<section class="accordion-section">
	<div class="grid">
		<div class="accordion-legend">
			<div class="legend-col-left">Module</div>
			<div class="legend-col-center">Phase</div>
			<div class="legend-col-right">Anzahl der Unterrichtsstunden</div>
		</div>
		<div class="accordion-list">
			<?php foreach ($block->items()->toStructure() as $index => $item): ?>
				<details class="accordion-item" <?= $index == 0 ? "open" : "" ?>>
					<summary class="accordion-header">
						<div class="accordion-header-col-left">
							<?php snippet('icon', [
								'name' => 'chevron',
								'size' => '24',
								'class' => 'accordion-icon'
							]) ?>
							<h3 class="accordion-title"><?= $item->title() ?></h3>
						</div>

						<div class="accordion-header-col-center">
							<p class="section-label"><?= $item->phase() ?></p>
						</div>

						<div class="accordion-header-col-right">
							<p class="accordion-duration">
								<span class="duration-value"><?= $item->lessonlength() ?></span>
								<span class="duration-suffix"> min</span>
							</p>
						</div>
					</summary>

					<div class="accordion-content">
						<div class="accordion-content-text">
							<div class="accordion-description">
								<?= $item->description()->kt() ?>
							</div>

							<?php if ($item->material()->isNotEmpty()): ?>
								<div class="accordion-downloads">
									<h4 class="downloads-title">Materialien zum Download</h4>
									<ul class="downloads-list">
										<?php foreach ($item->material()->toFiles() as $file): ?>
											<li>
												<a href="<?= $file->url() ?>" class="download-link" download>
													<!--ICON-->
													<?php snippet('icon', [
														'name' => 'download',
														'size' => '24',
														'class' => 'download-icon'
													]) ?>
													<span class="download-name"><?= $file->name() ?></span>
													<span class="download-size">[<?= $file->niceSize() ?>]</span>
												</a>
											</li>
										<?php endforeach ?>
									</ul>
								</div>
							<?php endif ?>
						</div>

						<?php if ($item->images()->isNotEmpty()): ?>
							<div class="accordion-images">
								<div class="slider" data-slider>
									<?php $images = $item->images()->toFiles() ?>

									<?php snippet('molecules/slider', ['total' => count($images)], slots: true) ?>
									<?php foreach ($images as $image) : ?>
										<?php snippet('molecules/image', ['image' => $image, 'class' => 'accordion-image']) ?>
									<?php endforeach ?>
									<?php endsnippet() ?>
									<?php
									?>
								</div>
							</div>
						<?php endif ?>
					</div>
				</details>
			<?php endforeach ?>
		</div>
	</div>
</section>