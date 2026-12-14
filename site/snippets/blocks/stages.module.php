<?php
$assetManager->add('css', 'assets/css/blocks/stages.module.css', ['async' => false]);

$source = isset($block) && $block->type() !== "" ? $block : $page;

$linklabel = $linklabel ?? $source->linklabel();
$link = $link ?? $source->link()->toUrl();
$headline = $headline ?? $source->headline();
$description = $description ?? $source->description()->kti();
$backgroundColor = $backgroundColor ?? $source->backgroundColor();
?>

<section class="stage-module">
	<?php $bg = trim((string) $backgroundColor);
	$onDark = ($bg === 'green' || strcasecmp($bg, '#073B35') === 0) ? 'onDark' : '';
	?>
	<div class="grid">
		<div class="content">
			<?php snippet('button', [
				'kind' => 'link',
				'onDark' => $onDark,
				'link' => $site->index()->filterBy('intendedTemplate', 'in', ['modules'])->first()->url(),
				'label' => "Zurück zur Übersicht",
				'icon' => 'arrow-small',
				'icon_position' => 'leading'
			]) ?>

			<div class="content-inner">
				<div class="tags">
					<?php if (!$source->tag()->isEmpty()): ?>
						<?php snippet('atoms/tag', [
							'variant' => 'filled',
							'content' => $source->tag()
						]) ?>
					<?php endif ?>
					<?php if (!$source->duration()->isEmpty()): ?>
						<?php snippet('atoms/tag', [
							'variant' => 'dashed',
							'content' => $source->duration()
						]) ?>
					<?php endif ?>
				</div>

				<h1 class="h1 <?= esc($onDark, 'attr') ?>">
					<?= $headline ?>
				</h1>
				<p class="p2 <?= esc($onDark, 'attr') ?>">
					<?= $description ?>
				</p>
			</div>

			<div class="buttons">
				<?php $downloadFiles = $source instanceof \Kirby\Cms\Page ? materialDownloadFiles($source) : null ?>
				<?php if ($downloadFiles?->isNotEmpty()): ?>
					<?php snippet('button', [
						'kind' => 'primary',
						'onDark' => $onDark,
						'link' => $source->url() . '/download',
						'icon' => 'download',
						'label' => "Materialien herunterladen",
					]) ?>
				<?php endif ?>

				<?php if ($source->showAnchor()->toBool() === true): ?>
					<?php snippet('button', [
						'kind' => 'secondary',
						'onDark' => 'onDark',
						'link' => "#" . $source->anchor(),
						'label' => $source->anchorLabel(),
					]) ?>
				<?php endif ?>
			</div>
		</div>

		<div class="images-wrapper">
			<div class="images">
				<?php foreach ($source->titleImage()->toFiles()->slice(0, 2) as $image) : ?>
					<?php snippet('molecules/image', ['image' => $image, 'class' => 'accordion-image']) ?>
				<?php endforeach ?>
			</div>
		</div>
	</div>
</section>