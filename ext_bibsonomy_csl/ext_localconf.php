<?php
if (!defined('TYPO3_MODE')) {
	die ('Access denied.');
}

Tx_Extbase_Utility_Extension::configurePlugin(
	$_EXTKEY,
	'Publicationlist',
	array(
		'Publication' => 'list',
		
	),
	// non-cacheable actions
	array(
		'Publication' => '',
		'Backend' => 'create, delete, ',
		'Tag' => '',
		
	)
);

Tx_Extbase_Utility_Extension::configurePlugin(
	$_EXTKEY,
	'Tagcloud',
	array(
		'Tag' => 'list',
		
	),
	// non-cacheable actions
	array(
		'Publication' => '',
		'Backend' => 'create, delete, ',
		'Tag' => '',
		
	)
);

?>