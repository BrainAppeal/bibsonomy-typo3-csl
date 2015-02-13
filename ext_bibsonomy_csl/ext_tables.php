<?php

if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}


\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
        'AcademicPuma.'.$_EXTKEY,
        'PublicationList',
        'Publication List from PUMA/BibSonomy'
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
        'AcademicPuma.'.$_EXTKEY,
        'TagCloud', 
        'Tag Cloud from PUMA/BibSonomy'
);


\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr(
        'tt_content.pi_flexform.extbibsonomycsl_publicationlist.list', 'EXT:ext_bibsonomy_csl/Configuration/FlexForms/locallang_csh_flexform.xml'
);


if (TYPO3_MODE === 'BE') {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerModule(
            'AcademicPuma.'.$_EXTKEY, 
            'web', 
            'cslstyles', 
            '', 
            array(
                'Backend' => 'list,new,create,import,delete,upload'
                ), 
            array(
                'access' => 'user,group',
                'icon' => 'EXT:ext_bibsonomy_csl/ext_icon.gif',
                'labels' => 'LLL:EXT:' . $_EXTKEY . '/Resources/Private/Language/locallang_mod.xml'
            )
    );
}

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile($_EXTKEY, 'Configuration/TypoScript', 'Setup');

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr('tx_extbibsonomycsl_domain_model_publication', 'EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_csh_tx_extbibsonomycsl_domain_model_publication.xml');
//t3lib_extMgm::allowTableOnStandardPages('tx_extbibsonomycsl_domain_model_publication');

$TCA['tx_extbibsonomycsl_domain_model_publication'] = array(
    'ctrl' => array(
        'title' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_publication',
        'label' => 'id',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'dividers2tabs' => TRUE,
        'sortby' => 'sorting',
        'versioningWS' => 2,
        'versioning_followPages' => TRUE,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => array(
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ),
        'searchFields' => 'id,title,year,json_source,',
        'dynamicConfigFile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath($_EXTKEY) . 'Configuration/TCA/Publication.php',
        'iconfile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extRelPath($_EXTKEY) . 'Resources/Public/Icons/tx_extbibsonomycsl_domain_model_publication.gif'
    ),
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr('tx_extbibsonomycsl_domain_model_citationstylesheet', 'EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_csh_tx_extbibsonomycsl_domain_model_citationstylesheet.xml');
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::allowTableOnStandardPages('tx_extbibsonomycsl_domain_model_citationstylesheet');
$TCA['tx_extbibsonomycsl_domain_model_citationstylesheet'] = array(
    'ctrl' => array(
        'title' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_citationstylesheet',
        'label' => 'id',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'dividers2tabs' => TRUE,
        'versioningWS' => 2,
        'versioning_followPages' => TRUE,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => array(
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ),
        'searchFields' => 'id,title,xml_source,',
        'dynamicConfigFile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath($_EXTKEY) . 'Configuration/TCA/CitationStylesheet.php',
        'iconfile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extRelPath($_EXTKEY) . 'Resources/Public/Icons/tx_extbibsonomycsl_domain_model_citationstylesheet.gif'
    ),
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr('tx_extbibsonomycsl_domain_model_tag', 'EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_csh_tx_extbibsonomycsl_domain_model_tag.xml');
//t3lib_extMgm::allowTableOnStandardPages('tx_extbibsonomycsl_domain_model_tag');
$TCA['tx_extbibsonomycsl_domain_model_tag'] = array(
    'ctrl' => array(
        'title' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_tag',
        'label' => 'href',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'dividers2tabs' => TRUE,
        'versioningWS' => 2,
        'versioning_followPages' => TRUE,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => array(
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ),
        'searchFields' => 'href,name,usercount,globalcount,',
        'dynamicConfigFile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath($_EXTKEY) . 'Configuration/TCA/Tag.php',
        'iconfile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extRelPath($_EXTKEY) . 'Resources/Public/Icons/tx_extbibsonomycsl_domain_model_tag.gif'
    ),
);

$TCA['tx_extbibsonomycsl_domain_model_document'] = array(
    'ctrl' => array(
        'id' => 'id',
        'fileName' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_document',
        'fileHash' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_document',
        'md5Hash' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_document',
        'userName' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xml:tx_extbibsonomycsl_domain_model_document',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'dividers2tabs' => TRUE,
        'sortby' => 'sorting',
        'versioningWS' => 2,
        'versioning_followPages' => TRUE,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => array(
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ),
        'searchFields' => 'id,fileName,userName,',
        'dynamicConfigFile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath($_EXTKEY) . 'Configuration/TCA/Document.php',
        'iconfile' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extRelPath($_EXTKEY) . 'Resources/Public/Icons/tx_extbibsonomycsl_domain_model_publication.gif'
    ),
);

$pluginSignature = "extbibsonomycsl_publicationlist"; //publication list

// not neccessary, because full TCA is always loaded in all context
// \TYPO3\CMS\Core\Utility\GeneralUtility::loadTCA('tt_content'); 

$TCA['tt_content']['types']['list']['subtypes_addlist'][$pluginSignature] = 'pi_flexform';
$TCA['tt_content']['types']['list']['subtypes_excludelist'][$pluginSignature] = 'layout,select_key';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
        $pluginSignature, 'FILE:EXT:' . $_EXTKEY . '/Configuration/FlexForms/setup.xml'
);


\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' {
            icon = '.\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extRelPath($_EXTKEY).'Resources/Public/Icons/plugin.png
            title = PUMA/BibSonomy Publication List
            description = Renders a publication list or a bibliography from PUMA or BibSonomy
            tt_content_defValues {
                CType = list
                list_type = ' . $pluginSignature . '
            }
    }
    templavoila.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' < mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . '');


$pluginSignature = "extbibsonomycsl_tagcloud"; //tag cloud

$TCA['tt_content']['types']['list']['subtypes_addlist'][$pluginSignature] = 'pi_flexform';
$TCA['tt_content']['types']['list']['subtypes_excludelist'][$pluginSignature] = 'layout,select_key';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
        $pluginSignature, 'FILE:EXT:' . $_EXTKEY . '/Configuration/FlexForms/setup_tagcloud.xml'
);


//::addPageTSConfig('<INCLUDE_TYPOSCRIPT: source="FILE:EXT:ext_bibsonomy_csl/Configuration/TypoScript/pageTsConfig.ts">');


\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('
    mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' {
            icon = '.\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extRelPath($_EXTKEY).'Resources/Public/Icons/plugin.png
            title = BibSonomy/PUMA Tag Cloud
            description = Renders a Tag Cloud from BibSonomy or PUMA
            tt_content_defValues {
                CType = list
                list_type = ' . $pluginSignature . '
            }
    }
    templavoila.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . ' < mod.wizards.newContentElement.wizardItems.plugins.elements.' . $pluginSignature . '');

include_once(\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath($_EXTKEY).'vendor/autoload.php');