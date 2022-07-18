<?php
defined('TYPO3') || die();

(static function() {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'ExtBibsonomyCsl',
        'PublicationList',
        [
            \AcademicPuma\BibsonomyCsl\Controller\PublicationController::class => 'list, show',
            \AcademicPuma\BibsonomyCsl\Controller\DocumentController::class => 'show, download'
        ],
        // non-cacheable actions
        []
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'ExtBibsonomyCsl',
        'TagCloud',
        [
            \AcademicPuma\BibsonomyCsl\Controller\TagController::class => 'list'
        ],
        // non-cacheable actions
        []
    );

    // wizards
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
        'mod {
            wizards.newContentElement.wizardItems.plugins {
                elements {
                    publicationlist {
                        iconIdentifier = ext_bibsonomy_csl-plugin-publicationlist
                        title = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:bibsonomycsl.publicationlist.name
                        description = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:bibsonomycsl.publicationlist.description
                        tt_content_defValues {
                            CType = list
                            list_type = bibsonomycsl_publicationlist
                        }
                    }
                    tagcloud {
                        iconIdentifier = ext_bibsonomy_csl-plugin-tagcloud
                        title = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:bibsonomycsl.tagcloud.name
                        description = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:bibsonomycsl.tagcloud.description
                        tt_content_defValues {
                            CType = list
                            list_type = bibsonomycsl_tagcloud
                        }
                    }
                }
                show = *
            }
       }'
    );
})();
