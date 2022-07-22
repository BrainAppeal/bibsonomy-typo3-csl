<?php
defined('TYPO3') || die();

(static function() {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'ExtBibsonomyCsl',
        'PublicationList',
        [
            \AcademicPuma\ExtBibsonomyCsl\Controller\PublicationController::class => 'list, show',
            \AcademicPuma\ExtBibsonomyCsl\Controller\DocumentController::class => 'show, download'
        ],
        // non-cacheable actions
        []
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'ExtBibsonomyCsl',
        'TagCloud',
        [
            \AcademicPuma\ExtBibsonomyCsl\Controller\TagController::class => 'list'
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
                        title = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:extbibsonomycsl.publicationlist.name
                        description = LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_be.xlf:extbibsonomycsl.publicationlist.description
                        tt_content_defValues {
                            CType = list
                            list_type = extbibsonomycsl_publicationlist
                        }
                    }
                    tagcloud {
                        iconIdentifier = ext_bibsonomy_csl-plugin-tagcloud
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
})();
