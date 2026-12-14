<?php

/**
 * @var Kirby\Cms\File $image
 */
$image = $image ?? null;
$class = $class ?? '';
$figure = $figure ?? true;
$sizes = $sizes ?? '100vw';

if (!$image) {
	return;
}

$options = [
	'image' => $image,
	'attributes' => [
		'img' => [
			'class' => $class,
			'alt' => $image->alt(),
			'sizes' => $sizes
		],
	],
	'srcset' => 'my-srcset',
	'loading' => 'lazy',
];

?>

<?php if ($figure): ?>
	<figure>
	<?php endif ?>
	<?php snippet('imagex-picture', $options) ?>
	<?php if ($figure && $image->copyright()->isNotEmpty()) : ?>
		<figcaption class="copyright"><?= $image->copyright() ?></figcaption>
	<?php endif ?>
	<?php if ($figure): ?>
	</figure>
<?php endif ?>