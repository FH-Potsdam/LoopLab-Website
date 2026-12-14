<?php
$assetManager->add('css', 'assets/css/molecules/research.publication-card.css');
$publication = $publication;
?>

<a href="<?= $publication->content()->get("url") ?>" class="research-publication-card" target="<?= get_link_target($publication->content()->get("url"), $site->url()) ?>">
	<div class="content">
		<div class="headline">
			<p class="year"><?= $publication->date()->toDate('Y') ?></p>
			<h3 class="title"><?= $publication->title() ?></h3>
		</div>
		<div class="details">
			<div class="authors">
				<?php foreach ($publication->people()->toEntries() as $author): ?>
					<p><?= $author ?></p>
				<?php endforeach ?>
			</div>
			<?php snippet('icon-button', [
				'hierarchy' => 'primary',
				'size' => '36',
				'icon' => 'external-link',
				'iconAlt' => "Publikation Öffnen",
			]); ?>
		</div>
	</div>
</a>