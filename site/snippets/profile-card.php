<?php
$assetManager->add('css', 'assets/css/profile-card.css');
$assetManager->add('css', 'assets/css/icons.css');

$name = $name ?? '';
$role = $role ?? '';
$email = $email ?? '';
$image = $image ?? null;
$description = $description ?? '';

?>
<div class="member">
	<header>
		<div>
			<h3><?= $name ?></h3>
			<p class="p2"><?= $role ?></p>
		</div>

		<?php snippet("icon-button", [
			"hierarchy" => "primary",
			"link" => "mailto:" . $email,
			"icon" => "mail",
			"iconSize" => "24",
			"iconAlt" => "E-Mail schreiben",
		]); ?>
	</header>

	<details name="team-member" class="team-member">
		<summary class="toggle-button">
			<?php snippet('icon', [
				'name' => 'chevron',
				'size' => '36',
				'class' => 'toggle-icon'
			]) ?>
		</summary>
		<div class="content">
			<?php if ($image): snippet('molecules/image', ['image' => $image]);
			endif ?>
			<div class="intro-container">
				<div class="intro-content">
					<p><?= $description ?></p>
				</div>
				<button type="button" class="toggle-button open-only" onclick="this.closest('details').removeAttribute('open')" aria-label="Details schließen">
					<?php snippet('icon', [
						'name' => 'chevron',
						'size' => '36',
						'class' => 'toggle-icon'
					]) ?>
				</button>
			</div>

		</div>
	</details>
</div>