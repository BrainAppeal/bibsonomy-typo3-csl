<?php

if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

Tx_Extbase_Utility_Extension::configurePlugin(
        $_EXTKEY, 
        'Publicationlist', 
        array(
            'Publication' => 'list,bibtex,endnote',
            'Document' => 'download, preview',
        ),
        // non-cacheable actions
        array(
            'Publication' => 'bibtex,endnote',
            'Backend' => 'create, delete, ',
            'Tag' => '',
            'Document' => 'download, preview',
        ),
        Tx_Extbase_Utility_Extension::PLUGIN_TYPE_PLUGIN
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
        ),
        Tx_Extbase_Utility_Extension::PLUGIN_TYPE_PLUGIN
);
?>