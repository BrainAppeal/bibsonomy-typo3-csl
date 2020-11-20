<?php

if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'AcademicPuma.ext_bibsonomy_csl',
    'PublicationList',
    'Publication List from PUMA/BibSonomy'
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'AcademicPuma.ext_bibsonomy_csl',
    'TagCloud',
    'Tag Cloud from PUMA/BibSonomy'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr('tt_content.pi_flexform.extbibsonomycsl_publicationlist.list',
    'EXT:ext_bibsonomy_csl/Configuration/FlexForms/locallang_csh_flexform.xml');

if (TYPO3_MODE === 'BE') {
    /**
     * Registers a Backend Module
     */
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerModule(
        'AcademicPuma.ext_bibsonomy_csl',
        'System',
        // Make module a submodule of 'web'
        'bibsonomybackend',    // Submodule key
        'top',                        // Position
        array(
            'Backend'   => 'index, list, create, import, delete, upload, json',
            'BasicAuth' => 'list, edit, update, new, create, delete',
            'OAuth'     => 'list, delete, oauth, callback'
        ), array(
            'access' => 'user,group',
            'icon'   => 'EXT:ext_bibsonomy_csl/Resources/Public/Icons/logo.svg',
            'labels' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_bibsonomybackend.xlf',
        ));
}

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr('tx_extbibsonomycsl_domain_model_citationstylesheet',
    'EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_csh_tx_extbibsonomycsl_domain_model_citationstylesheet.xml'
);

/**
 * PLUGIN: Publication List
 */

$pluginSignature = "extbibsonomycsl_publicationlist"; //publication list

$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_addlist'][$pluginSignature]     = 'pi_flexform';
$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_excludelist'][$pluginSignature] = 'layout,select_key';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
    $pluginSignature,
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/PublicationList.xml'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' {
            icon = LLL:EXT:ext_bibsonomy_csl/Resources/Public/Icons/logo.svg
            title = PUMA/BibSonomy Publication List
            description = Renders a publication list or a bibliography from PUMA or BibSonomy
            tt_content_defValues {
                CType = list
                list_type = ' . $pluginSignature . '
            }
    }
    templavoila.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' < mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ''
);

/**
 * PLUGIN: Tag Cloud
 */

$pluginSignature = "extbibsonomycsl_tagcloud"; //tag cloud

$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_addlist'][$pluginSignature]     = 'pi_flexform';
$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_excludelist'][$pluginSignature] = 'layout,select_key';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue($pluginSignature,
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/TagCloud.xml'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' {
            icon = LLL:EXT:ext_bibsonomy_csl/Resources/Public/Icons/logo.svg
            title = PUMA/BibSonomy Tag Cloud
            description = Renders a Tag Cloud from PUMA or BibSonomy
            tt_content_defValues {
                CType = list
                list_type = ' . $pluginSignature . '
            }
    }
    templavoila.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' < mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ''
);

/**
 * PLUGIN: Publication Details
 */

$pluginSignature = "extbibsonomycsl_publicationdetails"; //publication details

$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_addlist'][$pluginSignature]     = 'pi_flexform';
$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_excludelist'][$pluginSignature] = 'layout,select_key';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
    $pluginSignature,
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/PublicationDetails.xml'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' {
            icon = LLL:EXT:ext_bibsonomy_csl/Resources/Public/Icons/logo.svg
            title = PUMA/BibSonomy Details View
            description = Use this plugin to display details of a single publication.
            tt_content_defValues {
                CType = list
                list_type = ' . $pluginSignature . '
            }
    }
    templavoila.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' < mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ''
);
