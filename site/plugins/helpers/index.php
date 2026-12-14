<?php

function pixels($structure)
{
	$html = '';
	foreach ($structure as $pixel) {
		$class = [
			$pixel->horizontal(),
			$pixel->vertical(),
			"show-mobile-" . $pixel->content()->get('show-mobile'),
			"mobile-" . $pixel->content()->get('vertical-mobile'),
			"mobile-" . $pixel->content()->get('horizontal-mobile')
		];
		$html .= snippet('molecules/pixels', [
			'class' => join(" ", $class)
		]);
	}
	return $html;
}
