<?php
if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

$GLOBALS['TYPO3_CONF_VARS']['FE']['pageNotFoundOnCHashError'] = false;
$GLOBALS['TYPO3_CONF_VARS']['FE']['pageNotFoundOnCHashEmpty'] = false;
$GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'][] = 'tx_extbibsonomycsl_publicationlist[intraHash],tx_extbibsonomycsl_publicationlist[fileName],tx_extbibsonomycsl_publicationlist[userName],tx_extbibsonomycsl_publicationlist[preview],tx_extbibsonomycsl_publicationlist[action],tx_extbibsonomycsl_publicationlist[controller]';

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin('AcademicPuma.' . $_EXTKEY, 'Publicationlist', array(
    'Publication' => 'list, details',
    'Document' => 'download, preview, view',

));

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin('AcademicPuma.' . $_EXTKEY, 'Tagcloud', array(
    'Tag' => 'list',

));

