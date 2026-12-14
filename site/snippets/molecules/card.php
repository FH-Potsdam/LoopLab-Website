<?php
$assetManager->add('css', 'assets/css/molecules/card.css');
$title = $title ?? '';
$tag = $tag ?? '';
$image = $image ?? null;
$location = $location ?? '';
$link = $link ?? null;
$type = $type ?? '';
?>

<?php if ($type === 'module') : ?>
	<a class="card page-link" href="<?= $link ?>" target="<?= get_link_target($link, $site->url()) ?>">
		<div class="card-image">
			<?php snippet('molecules/image', ['image' => $image]) ?>
			<p class="card-tag"><?= $tag ?></p>
		</div>
		<div class="card-content">
			<h3 class="h3"><?= $title ?></h3>
			<?php snippet('icon', [
				'name' => "arrow",
				'class' => "arrow"
			]) ?>
		</div>
	</a>
<?php else : ?>
	<div class="card partner">
		<div class="card-image">
			<?php snippet('molecules/image', ['image' => $image]) ?>
		</div>
		<div class="card-content">
			<h3 class="h3"><?= $title ?></h3>
			<?php if ($location || $link) : ?>
				<div class="location-link-container">
					<?php if ($location) : ?>
						<p>
							<?php snippet('icon', [
								'name' => "location",
							]) ?>
							<?= $location ?>
						</p>
					<?php endif ?>
					<?php if ($link) : ?>
						<a href="<?= $link ?>" target="_blank" rel="noopener noreferrer">
							Website aufrufen
							<?php snippet('icon', [
								'name' => "external-link",
							]) ?>
						</a>
					<?php endif ?>
				</div>
			<?php endif ?>
		</div>
	</div>
<?php endif ?>