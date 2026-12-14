<?php
$assetManager->add("css", "assets/css/blocks/newsletter.css");
?>

<section class="newsletter">
	<div class="grid">
		<div class="newsletter-container">
			<div class="intro">
				<h2 class="h2-large"><?= $block->title()->kti() ?></h2>
				<p class="p2"><?= $block->body()->kti() ?></p>
			</div>
			<div class="signup">

				<?php snippet('molecules/dropdown', [
					'label' => "In welcher Rolle bist du hier?",
					'options' => [
						'lehrer' => 'Lehrer',
						'schuler' => 'Schüler',
						'eltern' => 'Eltern',
					]

				]) ?>

				<?php snippet('molecules/text-input', [
					'placeholder' => "Deine E-Mail Adresse",
					'showLabel' => false,

				]) ?>

				<?php snippet('button', [
					'kind' => 'primary',
					'onDark' => false,
					'link' => "",
					'label' => "Jetzt anmelden",
				]) ?>
			</div>
			<p class="disclaimer"><?= $block->disclaimer()->kti() ?></p>
		</div>

	</div>
</section>