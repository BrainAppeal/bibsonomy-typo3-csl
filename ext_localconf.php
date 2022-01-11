<?php

defined('TYPO3_MODE') or die();

if ('TYPO3_MODE' === 'BE') {
    $iconRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Core\Imaging\IconRegistry::class);
    if (!$iconRegistry->isRegistered('ext-bibsonomy-csl-icon')) {
        $iconRegistry->registerIcon(
            'ext-bibsonomy-csl-icon',
            \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
            ['source' => 'EXT:ext_bibsonomy_csl/Resources/Public/Icons/logo.svg']
        );
    }
}

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'ext_bibsonomy_csl', // extension name
    'PublicationList', // plugin name
    [
        AcademicPuma\ExtBibsonomyCsl\Controller\PublicationController::class => 'list, details',
        AcademicPuma\ExtBibsonomyCsl\Controller\DocumentController::class => 'download, preview, view'
    ], // controller actions
    [], // noncacheable controller
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT // plugin type
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'ext_bibsonomy_csl', // extension name
    'TagCloud', // plugin name
    [
        AcademicPuma\ExtBibsonomyCsl\Controller\TagController::class => 'list'
    ], // controller actions
    [], // noncacheable controller
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT // plugin type
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.extbibsonomycsl_publicationlist {
        iconIdentifier = ext-bibsonomy-csl-icon
        title = PUMA/BibSonomy Publication List
        description = Renders a publication list or a bibliography from PUMA or BibSonomy
        tt_content_defValues {
            CType = list
            list_type = extbibsonomycsl_publicationlist
        }
    }
');

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.extbibsonomycsl_tagcloud {
        iconIdentifier = ext-bibsonomy-csl-icon
        title = PUMA/BibSonomy Tag Cloud
        description = Renders a Tag Cloud from PUMA or BibSonomy
        tt_content_defValues {
            CType = list
            list_type = extbibsonomycsl_tagcloud
        }
    }
');

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.extbibsonomycsl_publicationdetails {
        iconIdentifier = ext-bibsonomy-csl-icon
        icon = LLL:EXT:ext_bibsonomy_csl/ext_icon.gif
        title = PUMA/BibSonomy Details View
        description = Use this plugin to display details of a single publication.
        tt_content_defValues {
            CType = list
            list_type = extbibsonomycsl_publicationdetails
        }
    }
');
