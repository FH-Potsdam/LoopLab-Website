<?php
$assetManager->add('js', 'assets/js/header.js');

/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
$headerColor = $headerColor ?? '#073b35';
$floating = $page->headerType()->toBool();
$raw = trim((string)($page->headerColor()->value() ?? $headerColor));
$hex = strtolower($raw);
$map = [
	'#073b35' => 'green',
	'#d3eefb' => 'blue',
	'#f5f1ec' => 'beige',
	'#ffffff' => 'white',
];
$colorClass = $map[$hex] ?? '';
$onDark = ($hex == '#073b35') ? 'onDark' : '';

?>
<!DOCTYPE html>
<html lang="de">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<?= css([
		'assets/css/global.css',
		'assets/css/fonts.css',
		'assets/css/header.css',
		'assets/css/molecules/image.css',
		'@auto',
	]) ?>

	<link rel="shortcut icon" type="image/x-icon" href="<?= url('favicon.ico') ?>">
	<?php snippet('seo/head'); ?>
</head>

<body>
	<header class="site-nav-wrapper <?= $floating ? 'floating' : '' ?> <?= $floating !== true ? esc($colorClass, 'attr') . ' ' . esc($onDark, 'attr') : '' ?>">
		<nav class="site-nav">
			<div class="logo-hamburger-wrapper">
				<a
					href="<?= $site->url() ?>"
					class="logo" aria-label="Zurück zur Startseite von Looplab.">
					<?= svg('assets/logos/looplab/looplab.svg') ?>
				</a>
				<button class="hamburger" type="button" aria-label="Menü öffnen" popovertarget="mobile-navigation">
					<span class="hamburger-icon-menu <?= $floating !== true ? esc($onDark, 'attr') : '' ?>">
						<?= svg('assets/icons/32px/ic-menu.svg') ?>
					</span>
				</button>
			</div>
			<?php if ($site->hasListedChildren()): ?>
				<ul>
					<?php foreach ($site->headerItems()->toPages() as $item) : ?>
						<li><a href="<?= $item->url() ?>" target="<?= get_link_target($item->url(), $site->url()) ?>" <?php e($item->isOpen(), 'class="active"') ?>>
								<?= $item->title()->esc() ?>
								<div class="arrow-icon">
									<?= svg('assets/icons/24px/ic-arrow.svg') ?>
								</div>
							</a></li>
					<?php endforeach ?>
				</ul>
				<dialog id="mobile-navigation" popover>
					<div class="logo-hamburger-wrapper">
						<a
							href="<?= $site->url() ?>"
							class="logo">
							<?= svg('assets/logos/looplab/looplab.svg') ?>
						</a>
						<button class="hamburger" type="button" aria-label="Menü schließen" popovertarget="mobile-navigation" popovertargetaction="hide">
							<span class="hamburger-icon-close">
								<?= svg('assets/icons/24px/ic-close.svg') ?>
							</span>
						</button>
					</div>
					<ul>
						<?php foreach ($site->headerItems()->toPages() as $item) : ?>
							<li><a href="<?= $item->url() ?>" target="<?= get_link_target($item->url(), $site->url()) ?>" <?php e($item->isOpen(), 'class="active"') ?>>
									<?= $item->title()->esc() ?>
									<div class="arrow-icon">
										<?= svg('assets/icons/24px/ic-arrow.svg') ?>
									</div>
								</a></li>
						<?php endforeach ?>
					</ul>
				</dialog>
			<?php endif ?>
		</nav>
	</header>
	<main class="main">