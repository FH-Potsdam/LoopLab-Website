<?php
$assetManager->add('css', 'assets/css/footer.css');
$footerColor = $footerColor ?? '#fff';
$footerColor = (string)($page->footerColor()->value() ?? $footerColor);
?>
</main>

<footer>
	<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio viewBox="0 0 1440 120" fill="none" class="desktop">
		<path fill="<?= esc($footerColor, 'attr') ?>" d="M0 0h1440v120H0z" />
		<path fill="#d3eefb" d="M48 104h16v16H48zM80 104h16v16H80zM96 104h16v16H96z" />
		<path fill="#f5f1ec" d="M112 88h16v16h-16z" />
		<path fill="#d3eefb" d="M64 104h16v16H64z" />
		<path fill="#84cff5" d="M304 104h16V88h-16z" />
		<path fill="#279cd6" d="M336 104h16V88h-16zM352 104h16V88h-16z" />
		<path fill="#d3eefb" d="M368 120h16v-16h-16z" />
		<path fill="#f5f1ec" d="M320 104h16V88h-16z" />
		<path fill="#84cff5" d="M1120 104h16V88h-16z" />
		<path fill="#279cd6" d="M1152 104h16V88h-16zM1168 104h16V88h-16z" />
		<path fill="#d3eefb" d="M1184 120h16v-16h-16z" />
		<path fill="#f5f1ec" d="M1136 104h16V88h-16z" />
		<path fill="#d3eefb" d="M560 104h16v16h-16zM592 104h16v16h-16zM608 104h16v16h-16z" />
		<path fill="#f5f1ec" d="M624 88h16v16h-16z" />
		<path fill="#d3eefb" d="M576 104h16v16h-16z" />
		<path fill="#84cff5" d="M880 104h-16V88h16z" />
		<path fill="#279cd6" d="M848 104h-16V88h16zM832 104h-16V88h16z" />
		<path fill="#d3eefb" d="M816 120h-16v-16h16z" />
		<path fill="#f5f1ec" d="M864 104h-16V88h16zM0 72h16v16H0z" />
		<path fill="#05de9a" d="M32 72h16v16H32zM16 56h16v16H16z" />
		<path fill="#84cff5" d="M880 56v16h16V56zM880 72v16h16V72z" />
		<path fill="#d3eefb" d="M880 104v16h16v-16z" />
		<path fill="#fc9362" d="M880 88v16h16V88z" />
		<path fill="#d3eefb" d="M896 104h16v16h-16zM928 104h16v16h-16z" />
		<path fill="#05de9a" d="M912 88h16v16h-16z" />
		<path fill="#f5f1ec" d="M656 72v16h-16V72z" />
		<path fill="#d3eefb" d="M656 104v16h-16v-16z" />
		<path fill="#05de9a" d="M672 88v16h-16V88z" />
		<path fill="#f5f1ec" d="M448 88h16v16h-16z" />
		<path fill="#05de9a" d="M480 88h16v16h-16zM464 72h16v16h-16z" />
		<path fill="#d3eefb" d="M768 120v-16h16v16z" />
		<path fill="#fa6623" d="M768 104V88h16v16z" />
		<path fill="#279cd6" d="M784 88V72h16v16z" />
		<path fill="#d3eefb" d="M0 104h16v16H0zM16 104h16v16H16z" />
		<path fill="#fc9362" d="M16 88h16v16H16z" />
		<path fill="#fa6623" d="M32 88h16v16H32z" />
		<path fill="#84cff5" d="M128 88h16v16h-16zM144 88h16v16h-16z" />
		<path fill="#fa6623" d="M176 88h16v16h-16z" />
		<path fill="#fc9362" d="M160 88h16v16h-16z" />
		<path fill="#d3eefb" d="M304 120h-16v-16h16zM288 120h-16v-16h16z" />
		<path fill="#279cd6" d="M272 104h-16V88h16z" />
		<path fill="#d3eefb" d="M1376 104h16v16h-16zM1408 104h16v16h-16z" />
		<path fill="#05de9a" d="M1392 88h16v16h-16z" />
		<path fill="#d3eefb" d="M384 104h16v16h-16zM416 104h16v16h-16z" />
		<path fill="#05de9a" d="M400 88h16v16h-16z" />
		<path fill="#d3eefb" d="M496 120h16v-16h-16zM512 120h16v-16h-16zM544 120h16v-16h-16zM528 120h16v-16h-16zM672 104h16v16h-16zM704 104h16v16h-16z" />
		<path fill="#05de9a" d="M688 88h16v16h-16z" />
		<path fill="#fc9362" d="M768 88h-16v16h16z" />
		<path fill="#fa6623" d="M752 88h-16v16h16z" />
		<path fill="#d3eefb" d="M736 104h-16v16h16z" />
		<path fill="#fc9362" d="M992 88h-16v16h16z" />
		<path fill="#fa6623" d="M976 88h-16v16h16z" />
		<path fill="#d3eefb" d="M960 104h-16v16h16zM1120 120h-16v-16h16zM1104 120h-16v-16h16z" />
		<path fill="#279cd6" d="M1088 104h-16V88h16z" />
		<path fill="#d3eefb" d="M192 104h16v16h-16zM208 104h16v16h-16zM240 104h16v16h-16zM224 104h16v16h-16zM1200 104h16v16h-16zM1232 104h16v16h-16z" />
		<path fill="#05de9a" d="M1216 88h16v16h-16z" />
		<path fill="#d3eefb" d="M432 120h16v-16h-16zM448 120h16v-16h-16zM480 120h16v-16h-16zM464 120h16v-16h-16z" />
		<path fill="#fc9362" d="M1376 88h-16v16h16z" />
		<path fill="#fa6623" d="M1360 88h-16v16h16z" />
		<path fill="#d3eefb" d="M1344 104h-16v16h16zM1008 104h16v16h-16zM1024 104h16v16h-16zM1056 104h16v16h-16zM1040 104h16v16h-16z" />
	</svg>
	<svg viewBox="0 0 390 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="mobile">
		<g clip-path="url(#clip0_848_102659)">
			<rect width="390" height="120" fill="<?= esc($footerColor, 'attr') ?>" />
			<rect width="16" height="16" transform="matrix(1 0 0 -1 240 104)" fill="#84CFF5" />
			<rect width="16" height="16" transform="matrix(1 0 0 -1 272 104)" fill="#279CD6" />
			<rect width="16" height="16" transform="matrix(1 0 0 -1 288 104)" fill="#279CD6" />
			<rect width="16" height="16" transform="matrix(1 0 0 -1 304 120)" fill="#D3EEFB" />
			<rect width="16" height="16" transform="matrix(1 0 0 -1 256 104)" fill="#F5F1EC" />
			<rect width="16" height="16" transform="matrix(-4.37114e-08 1 1 4.37114e-08 0 56)" fill="#84CFF5" />
			<rect width="16" height="16" transform="matrix(-4.37114e-08 1 1 4.37114e-08 0 72)" fill="#84CFF5" />
			<rect width="16" height="16" transform="matrix(-4.37114e-08 1 1 4.37114e-08 0 104)" fill="#D3EEFB" />
			<rect width="16" height="16" transform="matrix(-4.37114e-08 1 1 4.37114e-08 0 88)" fill="#FC9362" />
			<rect x="16" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="48" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="32" y="88" width="16" height="16" fill="#05DE9A" />
			<rect width="16" height="16" transform="matrix(-1 0 0 1 112 88)" fill="#FC9362" />
			<rect width="16" height="16" transform="matrix(-1 0 0 1 96 88)" fill="#FA6623" />
			<rect width="16" height="16" transform="matrix(-1 0 0 1 80 104)" fill="#D3EEFB" />
			<rect x="240" y="120" width="16" height="16" transform="rotate(180 240 120)" fill="#D3EEFB" />
			<rect x="224" y="120" width="16" height="16" transform="rotate(180 224 120)" fill="#D3EEFB" />
			<rect x="208" y="104" width="16" height="16" transform="rotate(180 208 104)" fill="#279CD6" />
			<rect x="320" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="352" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="336" y="88" width="16" height="16" fill="#05DE9A" />
			<rect x="128" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="144" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="176" y="104" width="16" height="16" fill="#D3EEFB" />
			<rect x="160" y="104" width="16" height="16" fill="#D3EEFB" />
		</g>
		<defs>
			<clipPath id="clip0_848_102659">
				<rect width="390" height="120" fill="white" />
			</clipPath>
		</defs>
	</svg>

	<div class="grid">
		<div class="footer-grid">
			<div class="description">
				<div class="text">
					<h2 class="h3"><?= $site->headline() ?></h2>
					<p class="p3"><?= $site->body()->kti() ?></p>
				</div>
				<?php if ($image = $site->funding()->toFile()): ?>
					<?php snippet('molecules/image', ['image' => $image, 'figure' => false]) ?>
				<?php endif ?>
			</div>
			<div class="nav nav-one">
				<?php snippet('atoms/section-label', [
					'text' => 'looplab',
				]); ?>
				<ul>
					<?php foreach ($site->navigation()->toStructure() as $item): ?>
						<li>
							<a href="<?= $item->link()->toUrl() ?>" target="<?= get_link_target($item->link()->toUrl(), $site->url()) ?>"><?= $item->label() ?></a>
						</li>
					<?php endforeach ?>
				</ul>
			</div>
			<div class="nav nav-two">
				<?php snippet('atoms/section-label', [
					'text' => 'Kontakt',
				]); ?>
				<ul>
					<?php foreach ($site->kontakt()->toStructure() as $item): ?>
						<li>
							<a href="<?= $item->link()->toUrl() ?>" target="<?= get_link_target($item->link()->toUrl(), $site->url()) ?>"><?= $item->label() ?></a>
						</li>
					<?php endforeach ?>
				</ul>
			</div>
			<!-- <div class="newsletter">
			<?php snippet('atoms/section-label', [
				'text' => 'Newsletter',
			]); ?>
		</div> -->

			<div class="bottom-row">
				<div class="logos">
					<?php foreach ($site->logos()->toStructure() as $logo): ?>
						<a href="<?= $logo->link()->toUrl() ?>" target="<?= get_link_target($logo->link()->toUrl(), $site->url()) ?>">
							<?php if ($image = $logo->logo()->toFile()): ?>
								<?php snippet('molecules/image', ['image' => $image, 'figure' => false]) ?>
							<?php endif ?>
						</a>
					<?php endforeach ?>
				</div>

				<p class="p3"><?= $site->credits()->kti() ?></p>
			</div>
		</div>
	</div>

</footer>

<?= js([
	'@auto',
]) ?>
<?php snippet('seo/schemas'); ?>
</body>

</html>