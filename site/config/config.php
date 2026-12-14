<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers.php';

return [
	// 'debug' => str_ends_with($_SERVER['SERVER_NAME'] ?? '', '.test') || @$_SERVER['SERVER_NAME'] === 'localhost', // enable debug for domains that end on ".test"
	'debug' => true,
	'slugs' => 'de',
	'panel' => [
		'css' => 'assets/css/panel.css'
	],
	'moinframe' => [
		'loop' => [
			'enabled' => false,
		]
	],
	'timnarr.imagex' => [
		'cache' => true,
		'compareFormatsWeights' => 'mobile',
		'customLazyloading' => false,
		'formats' => [
			// 'jpgxl',
			'avif',
			'webp'
		],
		'addOriginalFormatAsSource' => false,
		'noSrcsetInImg' => false,
		'relativeUrls' => false,
	],
	'thumbs' => [
		"driver" => "imagick",
		'srcsets' => [
			'my-srcset' => [ // preset for JPEG and PNG
				'400w'  => ['width' =>  400, 'crop' => true, 'quality' => 65,],
				'800w'  => ['width' =>  800, 'crop' => true, 'quality' => 65],
				'1200w' => ['width' => 1200, 'crop' => true, 'quality' => 65],
			],
			'my-srcset-webp' => [ // preset for webp
				'400w'  => ['width' =>  400, 'crop' => true, 'quality' => 65, 'format' => 'webp', 'sharpen' => 10],
				'800w'  => ['width' =>  800, 'crop' => true, 'quality' => 65, 'format' => 'webp', 'sharpen' => 10],
				'1200w' => ['width' => 1200, 'crop' => true, 'quality' => 65, 'format' => 'webp', 'sharpen' => 10],
			],
			'my-srcset-avif' => [ // preset for avif
				'400w'  => ['width' =>  400, 'crop' => true, 'quality' => 65, 'format' => 'avif', 'sharpen' => 25],
				'800w'  => ['width' =>  800, 'crop' => true, 'quality' => 65, 'format' => 'avif', 'sharpen' => 25],
				'1200w' => ['width' => 1200, 'crop' => true, 'quality' => 65, 'format' => 'avif', 'sharpen' => 25],
			],
			'my-srcset-jpgxl' => [ // preset for jpegxl
				'400w'  => ['width' =>  400, 'crop' => true, 'quality' => 65, 'format' => 'jpgxl'],
				'800w'  => ['width' =>  800, 'crop' => true, 'quality' => 65, 'format' => 'jpgxl'],
				'1200w' => ['width' => 1200, 'crop' => true, 'quality' => 65, 'format' => 'jpgxl'],
			],
		],
	],
	'cache' => [
		'pages' => [
			'active' => true,
			'type'   => 'static'
		]
	],
	"panel.vue.compiler" => false,
	"content.salt" => "ce570096862f507b050c6e4cfc9c828c0e1952d0b76bc1fd1f19a5639a24409720702c46f85d8b95d655e0a76b44018fef275363d3532c3e8e99e8929504a66e",
	"cookie.key" => "23a4fdacba9b3fa5681b8242e1c79b9ef12c5b958255bc45c7fbd6409d641df81137746a07866c32f872005003b1f2cef66d4c114cd6e528422d03aa3f4ac447"
];
