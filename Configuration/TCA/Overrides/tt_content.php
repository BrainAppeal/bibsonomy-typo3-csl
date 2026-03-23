<?php
defined('TYPO3') || die();

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'ExtBibsonomyCsl',
    'PublicationList',
    'Publication List',
    'ext-bibsonomy-csl-icon'
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'ExtBibsonomyCsl',
    'TagCloud',
    'Tag Cloud',
    'ext-bibsonomy-csl-icon'
);

// Add FlexForm for PublicationList plugin
$publicationListPluginSignature = 'extbibsonomycsl_publicationlist';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/flexform_publicationlist.xml',
    $publicationListPluginSignature
);

// Add FlexForm for TagCloud plugin
$tagCloudPluginSignature = 'extbibsonomycsl_tagcloud';
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:ext_bibsonomy_csl/Configuration/FlexForms/flexform_tagcloud.xml',
    $tagCloudPluginSignature
);
