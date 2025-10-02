<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\FuncCall\SimplifyRegexPatternRector;
use Rector\CodeQuality\Rector\If_\ShortenElseIfRector;
use Rector\CodingStyle\Rector\String_\UseClassKeywordForClassNameResolutionRector;
use Rector\Config\RectorConfig;
use Rector\Php80\Rector\Class_\StringableForToStringRector;
use Rector\Symfony\CodeQuality\Rector\Class_\InlineClassRoutePrefixRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
    ])

    ->withAttributesSets(
        symfony: true,
        doctrine: true,
    )

    ->withPhpSets()

    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        instanceOf: true,
        typeDeclarations: true,
        privatization: true,
        strictBooleans: true,
        doctrineCodeQuality: true,
        symfonyCodeQuality: true,
        symfonyConfigs: true
    )

    ->withComposerBased(
        doctrine: true,
        twig: true,
        symfony: true,
    )

    ->withSkip([
        InlineClassRoutePrefixRector::class,
        SimplifyRegexPatternRector::class,
        ShortenElseIfRector::class,
        StringableForToStringRector::class,
        UseClassKeywordForClassNameResolutionRector::class,
    ])
;
