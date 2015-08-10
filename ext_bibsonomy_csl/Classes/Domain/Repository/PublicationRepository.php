<?php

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

namespace AcademicPuma\ExtBibsonomyCsl\Domain\Repository;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl').'vendor/autoload.php';

use \AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException;
use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\HttpException;
use AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication;
use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use \AcademicPuma\RestClient\Accessor\BasicAuthAccessor;
use AcademicPuma\RestClient\Accessor\OAuthAccessor;
use \AcademicPuma\RestClient\Config\Resourcetype;
use \TYPO3\CMS\Extbase\Persistence\Repository;

use \AcademicPuma\RestClient\RESTClient;

use \AcademicPuma\ExtBibsonomyCsl\Lib\CurlHttpRequest;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 * 
 */
class PublicationRepository extends Repository {

    /**
     * @var \AcademicPuma\RestClient\RESTClient
     */
    protected $restClient;
    
    /**
     *
     * @var string hash to identify the list 
     */
    protected $listHash;

    /**
     * Fetches publications from Bibsonomy API, depending on the settings of the
     * front-end plugin.
     *
     * @param array $settings
     *
     * @return array
     * @throws AuthenticationException
     */
    public function fetchPosts($settings) {

        if ($settings["bib_login_name"] == "" || $settings["bib_api_key"] == "") {
            throw new AuthenticationException("User name or API key for REST API was not set.");
        }

        // Initialize RESTClient
        $accessor = new BasicAuthAccessor($settings["bib_server"], $settings["bib_login_name"], $settings["bib_api_key"]);
        $this->restClient = new RESTClient($accessor);

        $grouping = $groupingName = $search = "";
        $tags = [];
        $start = $limit = 0;
        if (!empty($settings["bib_content_value"])) {
            $grouping = $settings["bib_content_key"];
            $groupingName = $settings["bib_content_value"];
        }

        if (!empty($settings["bib_tags"])) {
            $tags = explode(" ",$settings["bib_tags"]);
        }

        // exclude content with tags
        // prepends sys:not: to the tags
        if(!empty($settings['bib_unselect_tags'])) {
            $bTags = explode(" ", trim($settings['bib_unselect_tags']));
            foreach($bTags as $btag) {
                $tags[] = 'sys:not:'.trim($btag);
            }
        }

        if (!empty($settings["bib_search"])) {
            $search = $settings["bib_search"];
        }

        if (!empty($settings["bib_maxcount"])) {
            $limit = $settings["bib_maxcount"];
        }

        $resourceType = Resourcetype::BIBTEX;

        return $this->restClient->getPosts($resourceType, $grouping, $groupingName, $tags, "", $search, "xml", $start, $limit)->model();
    }

    public function getListHash() {
        return $this->listHash;
    }

    /**
     * @param string $userName
     * @param string $intraHash
     * @param array|Authentication $auth
     *
     * @return \AcademicPuma\RestClient\Model\ModelObject
     * @throws AuthenticationException
     */
    public function findByUserAndHash($userName, $intraHash, $auth) {

        $accessor = Helper::makeAccessor($auth);

        // Initialize RESTClient

        $this->restClient = new RESTClient($accessor);

        return $this->restClient->getPostDetails($userName, $intraHash)->model();
    }
}
