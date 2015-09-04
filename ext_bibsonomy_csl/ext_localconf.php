<?php
if (!defined('TYPO3_MODE')) {
	die('Access denied.');
}

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
	'AcademicPuma.' . $_EXTKEY,
	'Publicationlist',
	array(
		'Publication' => 'list',
		'Document' => 'download, preview',
		
	)
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
	'AcademicPuma.' . $_EXTKEY,
	'Tagcloud',
	array(
		'Tag' => 'list',
		
	)
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
	'AcademicPuma.' . $_EXTKEY,
	'Publicationdetails',
	array(
		'Publication' => 'details',
		'Document' => 'download,preview'
	)
);
