<?php
snippet('header', [
	'headerColor' => '#fffff'
])
?>
<?= css('assets/css/module.css') ?>

<?php snippet('blocks/stages.module') ?>

<article>
	<?php foreach ($page->blocks()->toBlocks() as $block) : ?>
		<div id="<?= $block->id() ?>"><?= $block ?></div>
	<?php endforeach ?>
</article>

<?php snippet('footer') ?>