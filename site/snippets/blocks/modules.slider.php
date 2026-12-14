<?php
$assetManager->add('css', 'assets/css/blocks/modules.slider.css');

$sectionLabel = $sectionLabel ?? $block->sectionLabel()->value();
$headline = $headline ?? $block->headline()->kti();
$description = $description ?? $block->description()->kti();
$actions = $actions ?? $block->actions()->value();
$link = $link ?? ($block->link()->isNotEmpty() ? $block->link()->toUrl() : null);
$linkLabel = $linkLabel ?? $block->linkLabel()->value();
$buttonLink = $buttonLink ?? ($block->buttonLink()->isNotEmpty() ? $block->buttonLink()->url()->toUrl() : null);
$buttonLabel = $buttonLabel ?? $block->buttonLabel()->value();
$modules = $modules ?? $block->featuredModules()->split();
?>

<section class="modules-slider">
	<?= pixels($block->pixels()->toStructure()) ?>
	<div class="grid">
		<div class="content">
			<div class="headline-group">
				<p class="section-label"><?= $sectionLabel ?></p>
				<h2 class="h2"><?= $headline ?></h2>
			</div>
			<?php if ($description && $description->isNotEmpty()) : ?>
				<p class="p2">
					<?= $description ?>
				</p>
			<?php endif ?>
			<?php if ($actions === 'button') : ?>
				<?php snippet('button', [
					'kind' => 'primary',
					'link' => $buttonLink ?? '#',
					'label' => $buttonLabel ?? '',
					'onDark' => ''
				]) ?>
			<?php endif ?>
			<?php if ($actions === 'link') : ?>
				<?php snippet('button', [
					'kind' => 'link',
					'link' => $link ?? '#',
					'label' => $linkLabel ?? '',
					'onDark' => ''
				]) ?>
			<?php endif ?>
		</div>
		<?php if (count($modules) > 0) : ?>
			<div class="slider" data-slider>
				<?php snippet('molecules/slider', ['total' => count($modules)], slots: true) ?>
				<?php foreach ($modules as $module_uid) : ?>
					<?php
					$module = $pages->find($module_uid);
					snippet('molecules/card', [
						'type' => 'module',
						'title' => $module->title(),
						'tag' => $module->tag()->value(),
						'image' => $module->titleImage()->toFile(),
						'link' => $module->url()
					])
					?>
				<?php endforeach ?>
				<?php endsnippet() ?>
			</div>
		<?php endif ?>
	</div>
</section>