<?php

if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'AcademicPuma.'.$_EXTKEY,
        'Publicationlist', 
        array(
            'Publication' => 'list,bibtex,endnote, details',
            'Document' => 'download, preview',
        ),
        // non-cacheable actions
        array(
            
            'Backend' => 'create, delete, ',
            'Tag' => '',
            'Document' => 'download, preview',
        ),
        \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_PLUGIN
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'AcademicPuma.'.$_EXTKEY,
        'Tagcloud', 
        array(
            'Tag' => 'list',
        ),
        // non-cacheable actions
        array(
            'Publication' => '',
            'Backend' => 'create, delete, ',
            'Tag' => '',
        ),
        \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_PLUGIN
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'AcademicPuma.'.$_EXTKEY,
    'Publicationdetails',
    array(
        'Publication' => 'details'
    ),
    // non-cacheable actions
    array(

    ),
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_PLUGIN
);