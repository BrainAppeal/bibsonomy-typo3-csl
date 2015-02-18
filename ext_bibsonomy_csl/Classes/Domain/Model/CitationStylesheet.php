<?php
namespace Academicpuma\ExtBibsonomyCsl\Domain\Model;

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

use \TYPO3\CMS\Extbase\DomainObject\AbstractEntity as AbstractEntity;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class CitationStylesheet extends AbstractEntity {

    /**
     * id
     *
     * @var string
     * @validate NotEmpty
     */
    protected $id;

    /**
     * title
     *
     * @var string
     * @validate NotEmpty
     */
    protected $title;

    /**
     * source of style
     *
     * @var string
     * @validate NotEmpty
     */
    protected $xmlSource;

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
     * Returns the xmlSource
     *
     * @return string $xmlSource
     */
    public function getXmlSource() {
        return $this->xmlSource;
    }

    /**
     * Sets the xmlSource
     *
     * @param string $xmlSource
     * @return void
     */
    public function setXmlSource($xmlSource) {
        $this->xmlSource = $xmlSource;
    }

}
