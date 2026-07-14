<?php

use AcademicPuma\ExtBibsonomyCsl\Controller\DocumentController;
use AcademicPuma\ExtBibsonomyCsl\Controller\PublicationController;
use AcademicPuma\ExtBibsonomyCsl\Controller\TagController;
use AcademicPuma\ExtBibsonomyCsl\Update\FlexformConfigValidationWizard;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || die();

ExtensionUtility::configurePlugin(
    'ExtBibsonomyCsl',
    'PublicationList',
    [
        PublicationController::class => 'list, show',
        DocumentController::class => 'show, download'
    ],
    // non-cacheable actions
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

ExtensionUtility::configurePlugin(
    'ExtBibsonomyCsl',
    'TagCloud',
    [
        TagController::class => 'list'
    ],
    // non-cacheable actions
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['ext/install']['update']['extBibsonomyCsl_flexformConfigValidationWizard']
    = FlexformConfigValidationWizard::class;
