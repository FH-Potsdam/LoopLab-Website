<?php
$assetManager->add('css', 'assets/css/buttons.css', ['async' => false]);
$assetManager->add('css', 'assets/css/icons.css');

$kind = $kind ?? 'primary';
$label = $label ?? '';
$link = $link ?? '#';
$icon = $icon ?? 'arrow-small';
/**
 * Icon Position
 * @var 'leading' | 'trailing' $icon_position
 */
$icon_position = $icon_position ?? 'trailing';
/**
 * If Background is Dark
 * @var bool $onDark
 */
$onDark = $onDark ?? false;
$showLabel = $showLabel ?? true;

?>
<?php if ($kind === 'link') : ?>
	<a
		class="<?= esc(trim($kind . ' ' . ($onDark ? "onDark" : '')), 'attr') ?> icon-<?= $icon_position ?>"
		href="<?= esc($link, 'attr') ?>"
		target="<?= esc(get_link_target($link, $site->url()), 'attr') ?>">
		<?= esc($label) ?>
		<?php snippet('icon', [
			'name' => $icon,
			'bg' => 'orange',
			'onDark' => $onDark,
			'class' => $icon
		]) ?>
	</a>
<?php else : ?>
	<a class="<?= esc(trim($kind . ' ' . $onDark . ' button'), 'attr') ?>" href="<?= esc($link, 'attr') ?>" target="<?= esc(get_link_target($link, $site->url()), 'attr') ?>">
		<?= esc($label) ?>
		<?php if (isset($icon)) : ?>
			<?php snippet('icon', [
				'name' => $icon,
				'bg' => 'orange',
				'onDark' => $onDark,
				'class' => $icon
			]) ?>
		<?php endif ?>
	</a>
<?php endif ?>