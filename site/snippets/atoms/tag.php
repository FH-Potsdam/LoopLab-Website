<?php
$assetManager->add('css', 'assets/css/atoms/tags.css');

/**
 * Tag Variant
 * @var 'filled' | 'dashed' | 'selected' $variant
 */
$variant = $variant ?? 'primary';

/**
 * Tag Content String
 * @var string $content
 */
$content = $content ?? false;

/**
 * If the tag is a button (interactive = true) or a span (interactive = false)
 * @var bool $interactive
 */
$interactive = $interactive ?? false;

?>

<?php if ($interactive == true): ?>

	<button class="tag <?= $variant ?>" type="button">
		<?= $content ?>
	</button>

<?php else: ?>

	<span class="tag <?= $variant ?>">
		<?= $content ?>
	</span>

<?php endif ?>