<?php

declare(strict_types=1);

(function /* staticache */ () {
	$root = __DIR__ . '/site/cache';

	if (php_sapi_name() === 'cli') {
		return;
	}

	if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD']) === false) {
		return;
	}

	$dirs = glob($root . '/' . $_SERVER['SERVER_NAME'] . '*', GLOB_ONLYDIR);
	if (empty($dirs)) {
		return;
	}
	$root = $dirs[0] . '/pages';

	$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
	$base = dirname($_SERVER['SCRIPT_NAME']);
	if ($base !== '/' && str_starts_with($uri, $base)) {
		$uri = substr($uri, strlen($base));
	}
	$uri = ltrim($uri, '/');

	$path = $root . '/' . $uri;
	if (is_file($path . '/index.html') === true) {
		$path = $path . '/index.html';
	} elseif (is_file($path) !== true) {
		return;
	}

	if ($mime = @mime_content_type($path)) {
		header("Content-Type: $mime");
	}

	die(file_get_contents($path));
})();

require 'kirby/bootstrap.php';

echo (new Kirby())->render();
