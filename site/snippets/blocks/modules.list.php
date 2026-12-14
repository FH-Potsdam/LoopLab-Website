<?php
$assetManager->add('css', 'assets/css/blocks/modules.list.css');
$assetManager->add('js', 'assets/js/blocks/modules.list.js');

$modules = $site->index()->filterBy('intendedTemplate', 'in', ['modules'])->first()->children();

?>

<section class="modules-list grid" style="background-color: <?= isset($block) && $block->type() !== "" ? $block->backgroundColor() : "var(--background-background-primary)" ?>">
	<?php foreach ($modules as $module): ?>
		<?php snippet('molecules/modules.card', [
			'module' => $module
		]) ?>
	<?php endforeach ?>
</section>