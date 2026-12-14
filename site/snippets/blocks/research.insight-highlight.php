<?php
$assetManager->add('css', 'assets/css/blocks/research.insight-highlight.css');

?>

<section class="research-insight-highlight">
	<div class="grid">
		<div class="highlight">
			<?php $first_item = null; ?>
			<?php foreach ($block->featuredResearch()->toPages() as $research_uid) : ?>
				<?php $researchItem = $pages->find($research_uid)  ?>
				<?php if ($researchItem) : ?>
					<?php snippet('molecules/research.insight-card', [
						'insight' => $researchItem,
						'image' => $first_item === null
					]) ?>
					<?php $first_item = $researchItem ?>
				<?php endif ?>
			<?php endforeach ?>
		</div>

		<?php snippet('button', [
			'kind' => 'link',
			'link' => $page->children()->template('insights')->first()->url(),
			'label' => "Alle Beiträge anzeigen",
		]) ?>
	</div>
</section>