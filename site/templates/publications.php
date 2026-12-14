<?php
$headerColor = "#073b35";
$footerColor = "var(--background-background-secondary-2)";
?>
<?php snippet('header') ?>
<?= css('assets/css/publications.css') ?>

<?php snippet('blocks/stages.stage-default') ?>

<section class="publications">
	<div class="grid">
		<?php foreach ($page->children() as $publication) : ?>
			<?php snippet("molecules/research.publication-card", ['publication' => $publication]) ?>
		<?php endforeach ?>
	</div>
</section>


<?php snippet('footer', [
	'footerColor' => "var(--background-background-secondary-2)"
]) ?>