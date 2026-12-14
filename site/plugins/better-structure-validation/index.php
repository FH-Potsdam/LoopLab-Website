<?php

require_once __DIR__ . '/lib/BetterBlocksField.php';
require_once __DIR__ . '/lib/ValidatingPage.php';

Kirby::plugin('woven/better-structure-validation', [
    'fields' => [
        'structure' => require __DIR__ . '/structure.php',
        'blocks'    => 'Woven\BetterBlocksField',
    ],
    'pageModels' => [
        'default' => 'Woven\ValidatingPage',
    ]
]);
