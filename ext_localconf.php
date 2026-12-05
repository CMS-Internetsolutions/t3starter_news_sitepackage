<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or exit('Access denied.');

// The news extension defines its Fluid paths with priority 140. The higher
// priority makes these sitepackage files the active NewsPage template paths.
ExtensionManagementUtility::addTypoScriptSetup(
    'tt_content.NewsPage {
    templateRootPaths.150 = EXT:t3starter_news_sitepackage/Resources/Private/Templates
    partialRootPaths.150 = EXT:t3starter_news_sitepackage/Resources/Private/Partials
}'
);