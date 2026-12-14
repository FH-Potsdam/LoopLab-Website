<?php
$assetManager->add("css", "assets/css/blocks/usp-group.css");
?>

<section class="usps">
	<div class="grid">
		<div class="usp-grid">
			<?php foreach ($block->usps()->toStructure() as $usp): ?>
				<?php if ($usp->link()->isEmpty()): ?>
					<div class="usp <?= $usp->type() ?>">
					<?php else: ?>
						<a class="usp <?= $usp->type() ?>" href="<?= $usp->link()->toUrl() ?>" target="<?= get_link_target($usp->link()->toUrl(), $site->url()) ?>">
						<?php endif ?>
						<div class="front">
							<h3 class="h2-large onDark"><?= $usp->title() ?></h3>
							<?php snippet('icons/usp/' . $usp->type()) ?>

							<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" class="button-icon">
								<rect width="32" height="32" transform="matrix(-1 0 0 1 32 0)" fill="white" />
								<path d="M11.7067 17.9941L10.4499 19.251L11.7067 20.5078L12.9635 19.251L11.7067 17.9941ZM11.7067 15.4795L10.4499 16.7363L11.7067 17.9932L12.9635 16.7363L11.7067 15.4795ZM11.7067 12.9648L10.4499 14.2227L11.7067 15.4795L12.9635 14.2227L11.7067 12.9648ZM14.2213 12.9648L15.4772 11.708L14.2204 10.4512L12.9635 11.708L11.7067 10.4512L10.4499 11.708L20.5036 21.7617L21.7604 20.5039L14.2213 12.9648ZM19.2487 10.4512L17.9918 11.708L16.734 10.4512L15.4772 11.708L16.734 12.9648L17.9918 11.709L19.2487 12.9648L20.5055 11.708L19.2487 10.4512Z" fill="black" />
							</svg>

						</div>

						<div class="back">
							<p class="p2"><?= $usp->description() ?></p>
						</div>
						<?php if ($usp->link()->isEmpty()): ?>
					</div>
				<?php else: ?>
					</a>
				<?php endif ?>
			<?php endforeach ?>
		</div>
	</div>
</section>