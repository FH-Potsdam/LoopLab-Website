<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add("css", "assets/css/blocks/testimonials-section.css");
?>

<section class="testimonials-section">
	<div class="grid">
		<div class="sticky">
			<h2 class="h2"><?= $block->headline() ?></h2>
			<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 142 122">
				<path fill="#ffa981" d="M51.34 12.83h12.83v12.84H77V12.83h12.83V0h19.25v12.83h19.26v12.84h12.83v32.08h-12.83v12.83H115.5v12.84h-12.83v12.83H89.83v12.83H77v12.84H64.17v-12.84H51.34V96.25H38.5V83.42H25.67V70.58H12.84V57.75H0V25.67h12.84V12.83h19.25V0h19.24z" />
			</svg>
		</div>
		<div class="testimonials">

			<?php

			$testimonials = $block->testimonials()->toStructure();
			$remaining = $testimonials;
			$columns = [];
			for ($i = 3; $i > 0; $i--) {
				$take = (int) ceil($remaining->count() / $i);
				$columns[] = $remaining->slice(0, $take);
				$remaining = $remaining->slice($take);
			}


			?>

			<?php for ($i = 0; $i < 3; $i++): ?>
				<div class="column-<?= $i ?>">
					<?php
					foreach ($columns[$i] as $testimonial): ?>
						<div class="testimonial">
							<p class="p2"><?= $testimonial->quote() ?></p>
							<hr />
							<div class="author">
								<div class="author-text">
									<p class="school"><?= $testimonial->school() ?></p>
									<p class="testimonee"><?= $testimonial->role() ?></p>
								</div>
								<?php snippet('icon', [
									'name' => "quote",
									'size' => 36
								]) ?>
							</div>
						</div>
					<?php endforeach ?>
				</div>
			<?php endfor ?>
		</div>
	</div>
</section>