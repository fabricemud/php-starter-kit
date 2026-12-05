<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRiskyAllowed(false)
    ->setCacheFile('vendor/cache/.php-cs-fixer.cache')
    ->setRules([
        '@auto' => true,
        '@PSR12' => true,
        "no_whitespace_before_comma_in_array" => true,
        "no_whitespace_in_blank_line"=> true,
        "no_whitespace_in_empty_array"=> true,
    ])
    ->setFinder(
        (new Finder())->in(__DIR__)
    );
