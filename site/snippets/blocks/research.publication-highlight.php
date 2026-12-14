<?php
$assetManager->add('css', 'assets/css/blocks/research.publication-highlight.css');

$sectionLabel = $sectionLabel ?? $block->sectionLabel();
$headline = $headline ?? $block->headline();
$description = $description ?? $block->description();

?>

<section class="research-publication-highlight">
	<div class="grid">
		<div class="info">
			<div class="title">
				<p class="section-label"><?= $sectionLabel ?></p>
				<h2 class="h2"><?= $headline ?></h2>
			</div>
			<p class="p2"><?= $description ?></p>
		</div>

		<div class="content">
			<div class="publications">
				<?php foreach ($block->featuredResearch()->toPages() as $research_uid) : ?>
					<?php $researchItem = $pages->find($research_uid)  ?>
					<?php if ($researchItem) : ?>
						<?php snippet('molecules/research.publication-card', [
							'publication' => $researchItem,
						]) ?>
					<?php endif ?>
				<?php endforeach ?>
			</div>

			<?php snippet('button', [
				'kind' => 'link',
				'link' => $site->index()->filterBy('intendedTemplate', 'in', ['publications'])->first()->url(),
				'label' => "Alle Publikationen anzeigen",
			]) ?>
		</div>
	</div>
</section>