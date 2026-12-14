<?php

use Kirby\Cms\Page;
use Kirby\Http\Response;
use Kirby\Toolkit\Str;

function materialDownloadFiles(Page $page): \Kirby\Cms\Files
{
	$files = new \Kirby\Cms\Files([]);

	foreach ($page->blocks()->toBlocks() as $block) {
		if ($block->type() !== 'accordion') {
			continue;
		}

		foreach ($block->items()->toStructure() as $item) {
			foreach ($item->material()->toFiles() as $file) {
				$files->append($file);
			}
		}
	}

	return $files;
}

Kirby::plugin('looplab/material-download', [
	'routes' => [
		[
			'pattern' => '(:all)/download',
			'method' => 'GET',
			'action' => function (?string $path = null) {
				$page = page($path);

				if ($page === null || $page->intendedTemplate()->name() !== 'module') {
					throw new \Kirby\Exception\NotFoundException('Page not found');
				}

				$files = materialDownloadFiles($page);

				if ($files->isEmpty()) {
					throw new \Kirby\Exception\NotFoundException('No materials available for download');
				}

				$zipPath = tempnam(sys_get_temp_dir(), 'material-download') . '.zip';
				$zip = new ZipArchive();

				if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
					throw new \Exception('Could not create zip file');
				}

				$usedNames = [];

				foreach ($files as $file) {
					$name = Str::slug($file->name()) . '.' . $file->extension();

					if (isset($usedNames[$name])) {
						$usedNames[$name]++;
						$name = Str::slug($file->name()) . '-' . $usedNames[$name] . '.' . $file->extension();
					} else {
						$usedNames[$name] = 0;
					}

					$zip->addFile($file->root(), $name);
				}

				$zip->close();

				$filename = 'material-' . Str::slug($page->title()) . '.zip';

				return Response::download($zipPath, $filename);
			}
		]
	]
]);
