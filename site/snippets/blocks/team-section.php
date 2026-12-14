<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add("css", "assets/css/blocks/team-section.css");
?>

<section class="team-section">
	<div class="grid">
		<div class="intro">
			<div class="title">
				<p class="section-label"><?= $block->sectionLabel() ?></p>
				<h2 class="h2"><?= $block->headline() ?></h2>
			</div>
			<p class="p2"><?= $block->text() ?></p>
		</div>

		<svg width="210" height="461" viewBox="0 0 210 461" fill="none" xmlns="http://www.w3.org/2000/svg" class="background-icons">
			<path d="M209.875 104.938L104.938 209.875L0 104.938L104.938 0L209.875 104.938ZM60.877 104.524L104.525 148.173L148.174 104.524L104.525 60.876L60.877 104.524Z" fill="white" />
			<path d="M0 410.879L156.953 251.987L209.013 302.108L50.1195 461L0 410.879Z" fill="white" />
		</svg>


		<div class="team">
			<?php
			foreach ($block->team()->toStructure() as $profile): ?>
				<?php
				snippet("profile-card", [
					"name" => $profile->name(),
					"role" => $profile->role(),
					"email" => $profile->email(),
					"image" => $profile->image()->toFile(),
					"description" => $profile->description(),
				]);
				?>
			<?php endforeach ?>
		</div>
	</div>
</section>