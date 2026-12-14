<?php
$assetManager->add('css', 'assets/css/molecules/modules.card.css');

$module = $module ?? null;
if (!isset($module)) return
?>

<a class="modules-card" href="<?= $module->url() ?>" data-topics="<?= join(";", $module->topics()->split()) ?>" target="<?= get_link_target($module->url(), $site->url()) ?>">
	<div class="content">
		<div class="content-top">
			<div class="tags">
				<?php if (!$module->tag()->isEmpty()): ?>
					<?php snippet('atoms/tag', [
						'variant' => 'filled',
						'content' => $module->tag()
					]) ?>
				<?php endif ?>
				<?php if (!$module->duration()->isEmpty()): ?>
					<?php snippet('atoms/tag', [
						'variant' => 'dashed',
						'content' => $module->duration()
					]) ?>
				<?php endif ?>
			</div>

			<h1 class="h2">
				<?= $module->headline() ?>
			</h1>
		</div>
		<div class="content-bottom">
			<p class="p2">
				<?= $module->description()->kti() ?>
			</p>
			<?php snippet("icon-button", [
				"hierarchy" => "primary",
				"icon" => "arrow",
				'size' => 36,
				"iconAlt" => "Zum Modul",
			]); ?>
		</div>
	</div>

	<div class="images">
		<?php snippet('molecules/image', ['image' => $module->titleImage()->toFiles()->first(), 'class' => 'accordion-image']) ?>
	</div>
</a>