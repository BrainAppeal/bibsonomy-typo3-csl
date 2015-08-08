<?php
namespace AcademicPuma\ExtBibsonomyCsl\Domain\Model;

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


use \TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class Authentication extends AbstractEntity {

    /**
     * User's User Name on the host system
     *
     * @var string
     */
    protected $hostUserName;

    /**
     * User's API Key on the host system
     *
     * @var string
     */
    protected $hostApiKey;

    /**
     * Serialized AccessToken
     * @var string
     */
    protected $serializedAccessToken;

    /**
     * Create date of the AccessToken
     * @var boolean
     */
    protected $enableAccessToken;

    /**
     * @var \DateTime
     */
    protected $accessTokenCreateDate;

    /**
     * @return string
     */
    public function getHostUserName() {

        return $this->hostUserName;
    }

    /**
     * @param string $hostUserName
     */
    public function setHostUserName($hostUserName) {

        $this->hostUserName = $hostUserName;
    }

    /**
     * @return string
     */
    public function getHostApiKey() {

        return $this->hostApiKey;
    }

    /**
     * @param string $hostApiKey
     */
    public function setHostApiKey($hostApiKey) {

        $this->hostApiKey = $hostApiKey;
    }

    /**
     * @return string
     */
    public function getSerializedAccessToken() {

        return $this->serializedAccessToken;
    }

    /**
     * @param string $serializedAccessToken
     */
    public function setSerializedAccessToken($serializedAccessToken) {

        $this->serializedAccessToken = $serializedAccessToken;
    }

    /**
     * @return boolean
     */
    public function isEnableAccessToken() {

        return $this->enableAccessToken;
    }

    /**
     * @param boolean $enableAccessToken
     */
    public function setEnableAccessToken($enableAccessToken) {

        $this->enableAccessToken = $enableAccessToken;
    }

    /**
     * @return \DateTime
     */
    public function getAccessTokenCreateDate() {

        return $this->accessTokenCreateDate;
    }

    /**
     * @param \DateTime $accessTokenCreateDate
     */
    public function setAccessTokenCreateDate($accessTokenCreateDate) {

        $this->accessTokenCreateDate = $accessTokenCreateDate;
    }



}
