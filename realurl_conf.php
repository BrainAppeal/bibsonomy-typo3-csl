<?php
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['realurl']['_DEFAULT'] = array(
    'preVars' => array(
    ),
    'fileName' => array (
        'index' => array(
            '_DEFAULT' => array(
                'keyValues' => array(
                )
            ),
        ),
    ),
    'postVarSets' => array(
        '_DEFAULT' => array (
            'publink' => array(
                array(
                    'GETvar' => 'tx_extbibsonomycsl_publicationlist[controller]',
                ),
                array(
                    'GETvar' => 'tx_extbibsonomycsl_publicationlist[action]',
                ),
                array(
                    'GETvar' => 'tx_extbibsonomycsl_publicationlist[preview]',
                ),
                array(
                    'GETvar' => 'tx_extbibsonomycsl_publicationlist[userName]',
                ),
                array(
                    'GETvar' => 'tx_extbibsonomycsl_publicationlist[intraHash]',
                ),
                array(
                    'GETvar' => 'tx_extbibsonomycsl_publicationlist[fileName]',
                ),
            ),
        ),
    ),
);