
<?php snippet('header') ?>
<?= css('assets/css/insights.css') ?>

<?php snippet('blocks/stages.stage-default') ?>

<section class="insights">
	<div class="grid">
		<?php foreach ($page->children() as $insight) : ?>
			<?php snippet("molecules/research.insight-card", ['insight' => $insight]) ?>
		<?php endforeach ?>
	</div>
</section>


<?php snippet('footer', [
	'footerColor' => "var(--background-background-secondary-2)G"
]) ?>