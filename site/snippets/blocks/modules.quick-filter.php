<?php
$assetManager->add("css", "assets/css/blocks/modules.quick-filter.css");
$assetManager->add("js", "assets/js/blocks/modules.quick-filter.js");
$topics = $site
	->index()
	->filterBy('intendedTemplate', 'in', ['modules'])
	->first()
	->topics()
	->toEntries();
?>

<section style="background-color: <?= $block->backgroundColor() ?>" class="modules-quick-filter grid">
	<div>
		<p class="label">Themenauswahl</p>
		<?php foreach ($topics as $topic): ?>

			<?php
			$length = count($site->index()->filterBy('intendedTemplate', 'in', ['modules'])->first()->children()->filter(
				fn($child) => in_array($topic->toString(), $child->topics()->split())
			));

			if ($length == 0) continue
			?>

			<?php snippet('atoms/tag', [
				'variant' => 'dashed',
				'content' => $topic,
				'interactive' => true
			]) ?>
		<?php endforeach; ?>
	</div>
</section>