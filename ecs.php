<?php

use Symplify\EasyCodingStandard\Config\ECSConfig;
use Symplify\EasyCodingStandard\ValueObject\Set\SetList;

return ECSConfig::configure()
    ->withPaths([__DIR__ . '/jooosi-fon.php', __DIR__ . '/src'])
    ->withSets([SetList::CLEAN_CODE, SetList::COMMON, SetList::PSR_12]);
