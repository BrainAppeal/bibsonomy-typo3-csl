<?php
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['realurl']=array (
    '_DEFAULT' =>
        array (
            'init' =>
                array (
                    'appendMissingSlash' => 'ifNotFile,redirect',
                    'emptyUrlReturnValue' => '/',
                ),
            'pagePath' =>
                array (
                    'rootpage_id' => '1',
                ),
            'fileName' =>
                array (
                    'defaultToHTMLsuffixOnPrev' => 0,
                    'acceptHTMLsuffix' => 1,
                    'index' =>
                        array (
                            'print' =>
                                array (
                                    'keyValues' =>
                                        array (
                                            'type' => 98,
                                        ),
                                ),
                        ),
                ),
            'preVars' => array(
                array(
                    'noMatch' => 'bypass',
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
                        array(
                            'GETvar' => 'cHash',
                        ),
                    ),
                ),
            ),
        ),
);
