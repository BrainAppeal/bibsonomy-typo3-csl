<?php
namespace Academicpuma\ExtBibsonomyCsl\Domain\Repository;

/* * *************************************************************
 *  Copyright notice
 *
 *  (c) 2012 
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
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

use \TYPO3\CMS\Extbase\Persistence\Repository;

use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\InvalidStylesheetException;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class CitationStylesheetRepository extends Repository {

    /**
     * Fetches citation stylesheet from database by using given stylesheet ID, independent
     * from page ID (pid).
     * 
     * @param integer $citationStylesheetId
     * @return \Academicpuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet 
     */
    public function findById($citationStylesheetId) {

        $query = $this->createQuery();
        
        $result = $query->matching($query->equals("id", $citationStylesheetId))->execute();
        $style = $result->getFirst();
        if ($style == null) {
            $result = $GLOBALS['TYPO3_DB']->exec_SELECTquery(
                    'id,title,xml_source', //col selection
                    'tx_extbibsonomycsl_domain_model_citationstylesheet', //table
                    "`id`='$citationStylesheetId'", //where clause
                    '', //order
                    'title', //sort
                    '');               //limit
            $i = 0;
            $st = array();
            if($result->num_rows > 0) {
                while ($row = $result->fetch_array()) {
                    $st[$i++] = $row;
                }

                $style = $this->objectManager->create('\\Academicpuma\\ExtBibsonomyCsl\\Domain\\Model\\CitationStylesheet');
                $style->setId($st[0]['id']);
                $style->setTitle($st[0]['title']);
                $style->setXmlSource($st[0]['xml_source']);
            }
        }
        
        if (empty($style)) {
            throw new InvalidStylesheetException("CSL style '".$citationStylesheetId."' not found. Import the missing style, clear the cache, and reload this page");
        }
        
        return $style;
    }

    /**
     *
     * @param \Academicpuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet $style 
     */
    public function add($style) {

        $uid = $GLOBALS["BE_USER"]->user["uid"];

        $record = array(
            'pid' => $style->getPid(),
            'id' => $style->getId(),
            'title' => $style->getTitle(),
            'xml_source' => $style->getXmlSource(),
            'tstamp' => mktime(),
            'crdate' => mktime(),
            'cruser_id' => $uid,
        );
        
        $res = $GLOBALS['TYPO3_DB']->exec_INSERTquery('tx_extbibsonomycsl_domain_model_citationstylesheet', $record);
    }
}
