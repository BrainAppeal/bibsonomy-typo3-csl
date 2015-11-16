<?php

namespace AcademicPuma\ExtBibsonomyCsl\Log;

use AcademicPuma\ExtBibsonomyCsl\Log\Writer\ExtBibSonomyCslFileWriter;
use TYPO3\CMS\Core\Log\LogLevel;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Short description
 *
 * @since 16.11.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
class Logger {


    /**
     * @var array<\TYPO3\CMS\Core\Log\Logger> $logger
     */
    private static $logger = [];

    /**
     * @param $className
     *
     * @return \TYPO3\CMS\Core\Log\Logger
     */
    public static function getLogger($className) {

        if (!isset(self::$logger[$className]) || empty(self::$logger[$className])) {
            self::$logger[$className] = GeneralUtility::makeInstance('TYPO3\CMS\Core\Log\LogManager')->getLogger($className);
            $writer = new ExtBibSonomyCslFileWriter();
            self::$logger[$className]->addWriter(LogLevel::DEBUG, $writer);
        }

        return self::$logger[$className];
    }
}