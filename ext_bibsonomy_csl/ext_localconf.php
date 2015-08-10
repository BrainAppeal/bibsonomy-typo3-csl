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
		
	),
	// non-cacheable actions
	array(
		'Authentication' => 'create, update, delete',
		
	)
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
	'AcademicPuma.' . $_EXTKEY,
	'Tagcloud',
	array(
		'Tag' => 'list',
		
	),
	// non-cacheable actions
	array(
		'Authentication' => 'create, update, delete',
		
	)
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
	'AcademicPuma.' . $_EXTKEY,
	'Publicationdetails',
	array(
		'Publication' => 'details',
		
	),
	// non-cacheable actions
	array(
		'Authentication' => 'create, update, delete',
		
	)
);
