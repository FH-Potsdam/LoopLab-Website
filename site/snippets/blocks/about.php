<?php
snippet("blocks/content-image", [
	'backgroundColor' => "#FFFFFF",
	'imageFile' => $site->about_image()->toFile(),
	'imagePosition' => "left",
	'sectionLabel' => $site->about_sectionlabel(),
	'headline' => $site->about_headline()->kti(),
	'description' => $site->about_description()->kti(),
	'toggleButton' => true,
	'buttonLink' => $site->about_buttonLink()->url()->toUrl(),
	'buttonLabel' => $site->about_buttonLabel(),
]);
