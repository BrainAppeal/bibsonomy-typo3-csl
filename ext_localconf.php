<?php
if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'AcademicPuma.ext_bibsonomy_csl',
    'Publicationlist',
    [
        'Publication' => 'list, details',
        'Document' => 'download, preview, view'
    ]
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'AcademicPuma.ext_bibsonomy_csl',
    'Tagcloud',
    [
        'Tag' => 'list'
    ]
);
