<?php

use AcademicPuma\ExtBibsonomyCsl\Controller\AuthenticationController;
use AcademicPuma\ExtBibsonomyCsl\Controller\BackendController;
use AcademicPuma\ExtBibsonomyCsl\Controller\CitationStylesheetController;

return [
    'system_ExtBibsonomyCsl' => [
        'parent' => 'system',
        'position' => ['bottom'],
        'access' => 'user,group',
        'iconIdentifier' => 'ext-bibsonomy-csl-icon',
        'labels' => 'LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xlf',
        'extensionName' => 'ExtBibsonomyCsl',
        'controllerActions' => [
            BackendController::class => [
                'index',
            ],
            CitationStylesheetController::class => [
                'list',
                'new',
                'create',
                'edit',
                'update',
                'delete',
                'upload',
                'import',
            ],
            AuthenticationController::class => [
                'list',
                'new',
                'create',
                'edit',
                'update',
                'delete',
                'oauth',
            ]
        ],
    ],
];
