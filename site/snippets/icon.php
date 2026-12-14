<?php
/**
 * Icon Snippet
 * 
 * Parameters:
 * - $name: Icon name without size/extension (e.g., 'arrow', 'close')
 * - $size: Icon size - 16, 20, 24, 32, or 'illustrative' (default: 24)
 * - $onDark: Whether icon is on dark background (default: '')
 * - $bg: Background variant - 'orange', 'none' (default: 'none')
 * - $class: Additional CSS classes (default: '')
 */

$name = $name ?? '';
$size = $size ?? '24';
$onDark = $onDark ?? '';
$bg = $bg ?? 'none';
$class = $class ?? '';

// Load embedded SVG data
$iconsData = require(__DIR__ . '/icons-data.php');

// Get SVG content
if (!isset($iconsData[$name])) {
    return;
}

$svgContent = $iconsData[$name];

// Determine color class based on onDark mode
$colorClass = $onDark ? 'icon-on-dark' : 'icon-default';

// Determine background class
$bgClass = $bg !== 'none' ? "icon-bg-{$bg}" : '';

// Output inline SVG with appropriate classes
?>
<span class="icon icon-<?= esc($size, 'attr') ?> <?= esc($colorClass, 'attr') ?> <?= esc($bgClass, 'attr') ?> <?= esc($class, 'attr') ?>">
    <?= $svgContent ?>
</span>
