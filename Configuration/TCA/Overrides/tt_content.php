<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || die();

$ll = 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:';

// Register both plugins as dedicated content types (CType).
// The plugin type (CType) is defined via configurePlugin() in ext_localconf.php.
$publicationListSignature = ExtensionUtility::registerPlugin(
    'ExtBibsonomyCsl',
    'PublicationList',
    $ll . 'extbibsonomycsl.publicationlist.name',
    'ext-bibsonomy-csl-icon',
    'plugins',
    $ll . 'extbibsonomycsl.publicationlist.description'
);

$tagCloudSignature = ExtensionUtility::registerPlugin(
    'ExtBibsonomyCsl',
    'TagCloud',
    $ll . 'extbibsonomycsl.tagcloud.name',
    'ext-bibsonomy-csl-icon',
    'plugins',
    $ll . 'extbibsonomycsl.tagcloud.description'
);

// Define the record type layout (showitem) for each CType, including the FlexForm field.
$showitem = '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            pi_flexform,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended,
';

$GLOBALS['TCA']['tt_content']['types'][$publicationListSignature]['showitem'] = $showitem;
$GLOBALS['TCA']['tt_content']['types'][$tagCloudSignature]['showitem'] = $showitem;

// Attach the FlexForm data structures to the matching CType.
ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/flexform_publicationlist.xml',
    $publicationListSignature
);

ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/flexform_tagcloud.xml',
    $tagCloudSignature
);
