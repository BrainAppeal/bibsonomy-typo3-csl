<?php

use AcademicPuma\ExtBibsonomyCsl\Controller\DocumentController;
use AcademicPuma\ExtBibsonomyCsl\Controller\PublicationController;
use AcademicPuma\ExtBibsonomyCsl\Controller\TagController;
use AcademicPuma\ExtBibsonomyCsl\Update\FlexformConfigValidationWizard;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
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
    []
);

ExtensionUtility::configurePlugin(
    'ExtBibsonomyCsl',
    'TagCloud',
    [
        TagController::class => 'list'
    ],
    // non-cacheable actions
    []
);

// wizards
ExtensionManagementUtility::addPageTSConfig(
    'mod {
        wizards.newContentElement.wizardItems.plugins {
            elements {
                publicationlist {
                    iconIdentifier = ext-bibsonomy-csl-icon
                    title = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:extbibsonomycsl.publicationlist.name
                    description = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:extbibsonomycsl.publicationlist.description
                    tt_content_defValues {
                        CType = list
                        list_type = extbibsonomycsl_publicationlist
                    }
                }
                tagcloud {
                    iconIdentifier = ext-bibsonomy-csl-icon
                    title = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:extbibsonomycsl.tagcloud.name
                    description = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:extbibsonomycsl.tagcloud.description
                    tt_content_defValues {
                        CType = list
                        list_type = extbibsonomycsl_tagcloud
                    }
                }
            }
            show = *
        }
    }'
);

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['ext/install']['update']['extBibsonomyCsl_flexformConfigValidationWizard']
    = FlexformConfigValidationWizard::class;
