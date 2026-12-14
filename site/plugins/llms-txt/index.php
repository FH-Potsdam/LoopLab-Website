<?php

use Kirby\Cms\Response;
use Woven\LlmsTxt\HtmlToMarkdown;

load([
    'Woven\\LlmsTxt\\HtmlToMarkdown' => __DIR__ . '/src/HtmlToMarkdown.php',
]);

Kirby::plugin('woven/llms-txt', [
    'routes' => [
        [
            'pattern' => 'llms.txt',
            'action' => function () {
                $site = site();
                $pages = $site->pages()->index()->filter(function ($page) {
                    return !$page->isErrorPage();
                });

                $url = $site->url();

                $content = '# ' . $site->title() . "\n\n";

                if ($site->headline()->isNotEmpty()) {
                    $content .= '> ' . strip_tags($site->headline()->kirbytext()->value()) . "\n\n";
                }

                if ($site->body()->isNotEmpty()) {
                    $content .= strip_tags($site->body()->kirbytext()->value()) . "\n\n";
                }

                $content .= "## Pages\n\n";

                foreach ($pages as $page) {
                    $title = $page->title();
                    $pageUrl = $page->uri() === ''
                        ? $url . '/index.md'
                        : $url . '/' . $page->uri() . '.md';
                    $content .= '- [' . $title . '](' . $pageUrl . ')';

                    if ($page->metadescription()->isNotEmpty()) {
                        $content .= ': ' . $page->metadescription()->value();
                    }

                    $content .= "\n";
                }

                return new Response($content, 'text/markdown; charset=utf-8');
            },
        ],
        [
            'pattern' => 'index.md',
            'action' => function () {
                return pageAsMarkdown(site()->homePage());
            },
        ],
        [
            'pattern' => 'index.html.md',
            'action' => function () {
                return pageAsMarkdown(site()->homePage());
            },
        ],
        [
            'pattern' => '(:all)\.md',
            'method' => 'GET',
            'action' => function (string $path) {
                $path = preg_replace('/\.md$/', '', $path);
                $page = page($path);

                if (!$page) {
                    return site()->errorPage();
                }

                return pageAsMarkdown($page);
            },
        ],
    ],
]);

function pageAsMarkdown(\Kirby\Cms\Page $page): Response
{
    $content = '# ' . $page->title() . "\n\n";

    if ($page->metadescription()->isNotEmpty()) {
        $content .= '> ' . $page->metadescription()->value() . "\n\n";
    }

    $blocks = $page->blocks()->toBlocks();

    if ($blocks->count() > 0) {
        $kirby = kirby();
        $site  = $kirby->site();
        $kirby->data = [
            'kirby' => $kirby,
            'site'  => $site,
            'pages' => $site->children(),
            'page'  => $page,
        ];

        $html = $blocks->toHtml();
        $content .= HtmlToMarkdown::convert($html);
    }

    $content .= "\n---\n\n*Page URL: " . $page->url() . "*\n";

    return new Response($content, 'text/markdown; charset=utf-8');
}
