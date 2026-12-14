<?php
$assetManager->add('css', 'assets/css/buttons.css');
$assetManager->add('css', 'assets/css/icons.css');

$hierarchy = $hierarchy ?? 'primary'; // primary | secondary | tertiary
$size = $size ?? '48'; // 48 | 36
$mode = $mode ?? 'light'; // light | dark
$state = $state ?? 'default'; // default | disabled | hover | focus-visible

$link = $link ?? '#';
$icon = $icon ?? 'arrow'; // Icon name without size/extension
$iconSize = $iconSize ?? '16';
$onDark = $onDark ?? '';
$iconAlt = $iconAlt ?? '';
$class = $class ?? '';

$classes = [
	'icon-button',
	$hierarchy,
	"size-{$size}",
	"mode-{$mode}",
	$onDark
];

if ($state === 'disabled') {
	$classes[] = 'disabled';
}

if ($class) {
	$classes[] = $class;
}

$classAttribute = implode(' ', $classes);

// Determine if we should output an anchor or button based on presence of a valid link
// but defaulting to a for now as in the original code.
$tag = $link && $link !== '#' && $state !== 'disabled' ? 'a' : 'button';
$disabledAttr = $state === 'disabled' ? 'disabled' : '';
$hrefAttr = $tag === 'a' ? 'href="' . esc($link, 'attr') . '"' : '';
$typeAttr = $tag === 'button' ? 'type="button"' : '';
?>
<<?= $tag ?> class="<?= esc($classAttribute, 'attr') ?>" <?= $hrefAttr ?> <?= $typeAttr ?> <?= $disabledAttr ?> <?php if ($iconAlt): ?>aria-label="<?= esc($iconAlt, 'attr') ?>" <?php endif; ?>>
	<?php snippet('icon', [
		'name' => $icon,
		'size' => $iconSize,
		// 'onDark' => $onDark,
		'class' => 'icon'
	]) ?>
</<?= $tag ?>>