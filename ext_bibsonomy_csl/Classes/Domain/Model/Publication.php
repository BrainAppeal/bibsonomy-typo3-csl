<?php

/* * *************************************************************
 *  Copyright notice
 *
 *  (c) 2012 Sebastian Boettger <boettger@cs.uni-kassel.de>, Knowledge and Data Engineering Group (University of Kassel)
 *  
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

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Domain/Model/ComparablePublication.php';

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class Tx_ExtBibsonomyCsl_Domain_Model_Publication extends Tx_Extbase_DomainObject_AbstractValueObject implements ComparablePublication {

    /**
     * id
     *
     * @var string
     * @validate NotEmpty
     */
    protected $id;

    /**
     * Publication Title
     *
     * @var string
     * @validate NotEmpty
     */
    protected $title;

    /**
     * Author names. Seperated by semicolon.
     * Family1, Given1; Family2, Given2;
     * @var string
     */
    protected $author;

    /**
     * year
     *
     * @var string
     */
    protected $year;

    /**
     * url
     * 
     * @var string
     *  
     */
    protected $url;

    /**
     * jsonSource
     *
     * @var string
     * @validate NotEmpty
     */
    protected $jsonSource;

    /**
     * documents
     * 
     * @var array
     */
    protected $documents;

    /**
     * 
     * @var string
     */
    protected $type;

    /**
     *
     * @var string $intraHash; 
     */
    protected $intraHash;

    /**
     * Returns the id
     *
     * @return string $id
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Sets the id
     *
     * @param string $id
     * @return void
     */
    public function setId($id) {
        $this->id = $id;
    }

    /**
     * Returns the title
     *
     * @return string $title
     */
    public function getTitle() {
        return $this->title;
    }

    /**
     * Sets the title
     *
     * @param string $title
     * @return void
     */
    public function setTitle($title) {
        $this->title = $title;
    }

    /**
     * Returns the authors
     *
     * @return string $author
     */
    public function getAuthor() {
        return $this->author;
    }

    /**
     * Sets the author
     *
     * @param string $author
     * @return void
     */
    public function setAuthor($author) {
        $this->author = $author;
    }

    /**
     * Returns the year
     *
     * @return string $year
     */
    public function getYear() {
        return $this->year;
    }

    /**
     * Sets the year
     *
     * @param string $year
     * @return void
     */
    public function setYear($year) {
        $this->year = $year;
    }

    /**
     *
     * @param string $url 
     */
    public function setUrl($url) {
        $this->url = $url;
    }

    /**
     *
     * @return string 
     */
    public function getUrl() {
        return $this->url;
    }

    /**
     * Returns the jsonSource
     *
     * @return string $jsonSource
     */
    public function getJsonSource() {
        return $this->jsonSource;
    }

    /**
     * Sets the jsonSource
     *
     * @param string $jsonSource
     * @return void
     */
    public function setJsonSource($jsonSource) {
        $this->jsonSource = $jsonSource;
    }

    /**
     * 
     * @return array $documents
     */
    public function getDocuments() {
        return $this->documents;
    }

    /**
     * 
     * @param array $documents
     * @return void
     */
    public function setDocuments(array $documents) {
        $this->documents = $documents;
    }

    /**
     * 
     * @return string $entrytype
     */
    public function getType() {
        return $this->type;
    }

    /**
     * 
     * @param string $entrytype
     */
    public function setType($type) {
        $this->type = $type;
    }

    /**
     * 
     * @param string $intraHash
     */
    public function setIntraHash($intraHash) {
        $this->intraHash = $intraHash;
    }

    /**
     * 
     * @return string $intraHash
     */
    public function getIntraHash() {
        return $this->intraHash;
    }

    /**
     * compares year for php sorting function
     * 
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $b
     * @return integer
     */
    public function cmpYear(Tx_ExtBibsonomyCsl_Domain_Model_Publication $b) {
        return $this->getYear() > $b->getYear() ? 1 : -1;
    }

    /**
     * compares author for php sorting function
     * 
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $b
     * @return integer
     */
    public function cmpAuthor(Tx_ExtBibsonomyCsl_Domain_Model_Publication $b) {
        return strcasecmp($this->getAuthor(), $b->getAuthor());
    }

    /**
     * compares title for php sorting function
     * 
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $b
     * @return integer
     */
    public function cmpTitle(Tx_ExtBibsonomyCsl_Domain_Model_Publication $b) {
        return strcasecmp($this->getTitle(), $b->getTitle());
    }

    /**
     * compares publication type for php sorting function
     * 
     * @todo: implement, if attribute entrytype is implemented in Bibsonomy API
     * 
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $b 
     * @param array $typeOrder
     * @return integer
     */
    public function cmpType(Tx_ExtBibsonomyCsl_Domain_Model_Publication $b, $typeOrder) {
        $key_a = array_keys($typeOrder, $this->getType());
        $key_b = array_keys($typeOrder, $b->getType());

        return $key_a > $key_b ? 1 : -1;
    }

}
