<?php

use \TYPO3\CMS\Core\Utility\GeneralUtility;
use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/* * *************************************************************
 *  Copyright notice
 *
 *  (c) 2013-2014 Stanislas Rolland <typo3(arobas)sjbr.ca>
 *  All rights reserved
 *
 *  This script is part of the Typo3 project. The Typo3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 * ************************************************************* */

/**
 * Class for updating the db
 */
class ext_update
{

    const EXTKEY = 'ext_bibsonomy_csl';

    /**
     * @var string Name of the extension this controller belongs to
     */
    protected $extensionName = 'StaticInfoTables';

    /**
     * @var TYPO3\CMS\Extbase\Object\ObjectManager Extbase Object Manager
     */
    protected $objectManager;

    /**
     * @var TYPO3\CMS\ExtensionManager\Utility\InstallUtility Extbase Install Tool
     */
    protected $installTool;

    /**
     * Main function, returning the HTML content
     *
     * @return string HTML
     */
    function main()
    {

        $content = '';

        $this->objectManager = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance('TYPO3\\CMS\\Extbase\\Object\\ObjectManager');
        $this->installTool   = $this->objectManager->get('TYPO3\\CMS\\ExtensionManager\\Utility\\InstallUtility');

        // Clear the class cache
        //$classCacheManager = $this->objectManager->get('SJBR\\StaticInfoTables\\Cache\\ClassCacheManager');
        //$classCacheManager->reBuild();

        $extensionSitePath = ExtensionManagementUtility::extPath(self::EXTKEY);

        $this->processDatabaseUpdates(self::EXTKEY);
        $content .= '<p>Processing database updates</p>';
        //$content .= '<p>Importing static table data...</p>';
        //$this->importStaticSqlFile($extensionSitePath);

        return $content;
    }

    /**
     * Processes the tables SQL File (ext_tables)
     *
     * @param string $extensionKey
     *
     * @return void
     */
    protected function processDatabaseUpdates($extensionKey)
    {

        $extensionSitePath = ExtensionManagementUtility::extPath($extensionKey);

        /*
        $extTablesSqlFile = $extensionSitePath . 'ext_tables.sql';
        $extTablesSqlContent = '';
        if (file_exists($extTablesSqlFile)) {
            $extTablesSqlContent .= GeneralUtility::getUrl($extTablesSqlFile);
        }
        if ($extTablesSqlContent !== '') {
            $this->installTool->updateDbWithExtTablesSql($extTablesSqlContent);
        }
        */

        $extTablesSqlFile    = $extensionSitePath . 'ext_tables_update-2.0.0-beta.sql';
        $extTablesSqlContent = '';
        if (file_exists($extTablesSqlFile)) {
            $extTablesSqlContent .= GeneralUtility::getUrl($extTablesSqlFile);
        }
        if (!empty($extTablesSqlContent)) {
            $this->installTool->$this->installTool->updateDbWithExtTablesSql($extTablesSqlContent);
        }
    }

    /**
     * Imports a static tables SQL File (ext_tables_static+adt)
     *
     * @param string $extensionSitePath
     *
     * @return void
     */
    protected function importStaticSqlFile($extensionSitePath)
    {

        $extTablesStaticSqlFile    = $extensionSitePath . 'ext_tables_static+adt.sql';
        $extTablesStaticSqlContent = '';
        if (file_exists($extTablesStaticSqlFile)) {
            $extTablesStaticSqlContent .= GeneralUtility::getUrl($extTablesStaticSqlFile);
        }
        if ($extTablesStaticSqlContent !== '') {
            $this->installTool->importStaticSql($extTablesStaticSqlContent);
        }
    }

    function access()
    {

        return false;
    }

}
