<?php
if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

$GLOBALS['TYPO3_CONF_VARS']['FE']['cHashOnlyForParameters'][] = '';
$GLOBALS['TYPO3_CONF_VARS']['FE']['pageNotFoundOnCHashError'][] = true;

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin('AcademicPuma.' . $_EXTKEY, 'Publicationlist', array(
        'Publication' => 'list, details',
        'Document'    => 'download, preview, view',

    ));

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin('AcademicPuma.' . $_EXTKEY, 'Tagcloud', array(
        'Tag' => 'list',

    ));

