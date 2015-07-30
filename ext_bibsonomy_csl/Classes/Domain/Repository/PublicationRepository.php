<?php
namespace AcademicPuma\ExtBibsonomyCsl\Domain\Repository;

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

use \AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException;
use \AcademicPuma\RestClient\Accessor\BasicAuthAccessor;
use \AcademicPuma\RestClient\Config\Resourcetype;
use \TYPO3\CMS\Extbase\Persistence\Repository;

use \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Publication;
use \AcademicPuma\RestClient\RESTClient;

use \AcademicPuma\ExtBibsonomyCsl\Lib\JsonUtils;
use \AcademicPuma\ExtBibsonomyCsl\Lib\CurlHttpRequest;
use \AcademicPuma\ExtBibsonomyCsl\Lib\Helper;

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

        /*
        // exclude content with tags
        // prepends sys:not: to the tags
        if(trim($this->settings['bib_unselect_tags']) != '') {
            $blacklistTags = array();
            $bTags = explode(" ", trim($this->settings['bib_unselect_tags']));
            foreach($bTags as $btag) {
                $btag = 'sys:not:'.$btag;
                $blacklistTags[] = $btag;
            }

            $qry['tags'] = trim($qry['tags'] . ' ' . implode(' ', $blacklistTags));
        }
         */

        if (!empty($settings["bib_search"])) {
            $search = $settings["bib_search"];
        }

        if (!empty($settings["bib_maxcount"])) {
            $limit = $settings["bib_maxcount"];
        }

        $resourceType = Resourcetype::BIBTEX;

        return $this->restClient->getPosts($resourceType, $grouping, $groupingName, $tags, "", $search, "xml", $start, $limit)->model();
    }

    /**
     * Fetches the JSON string after running the request with the given URL.
     * @param \AcademicPuma\ExtBibsonomyCsl\Lib\Url $url
     * @return String jsonString
     */
    public function getBibsonomyResponseBody(Url $url) {

        //creates request object
        $request = new CurlHttpRequest($url);
        

        //gets response object
        $response = $request->send();
        if ($response === false) {
            throw new \AcademicPuma\ExtBibsonomyCsl\Domain\Exception\HttpException(
                "HTTP Error. Maybe this happens because the server connection is blocked by a firewall.\n"
                . "Please contact your webmaster!", 14
            );
        }
        //returns body message of response
        return $response->getBody();
    }

    /**
     * returns url
     * @return \AcademicPuma\ExtBibsonomyCsl\Lib\Url
     */
    public function getUrl() {
        
        return $this->url;
    }

    public function getListHash() {
        return $this->listHash;
    }
}
