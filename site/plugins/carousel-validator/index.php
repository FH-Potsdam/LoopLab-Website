<?php
Kirby::plugin('woven/carousel-validator', [
	'validators' => [
		'evenFiles' => function ($value) {
			// Convert to array if it's a Files collection or string
			$files = is_array($value) ? $value : explode(',', (string)$value);

			// Filter out empty values
			$files = array_filter($files);

			$count = count($files);

			// Check if count is even (0, 2, 4, 6, etc.)
			if ($count % 2 !== 0) {
				throw new Exception('Du kannst nur eine gerade Anzahl an Bildern im Hero Block Carousel nutzen. Du hast ' . $count . ' Bild(er) ausgewählt.');
			}

			return true;
		}
	]
]);
