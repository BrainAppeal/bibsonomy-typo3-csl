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

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/Helper.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/Url.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/CurlHttpRequest.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/CurlHttpResponse.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/JsonUtils.php";

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 * 
 */
class Tx_ExtBibsonomyCsl_Domain_Repository_PublicationRepository extends Tx_Extbase_Persistence_Repository {

    /**
     *
     * @var Tx_ExtBibsonomyCsl_Url 
     */
    protected $url;

    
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
     * @return array<Tx_ExtBibsonomyCsl_Domain_Model_Publication>
     */
    public function fetchPublications($settings) {

        if (trim($settings["bib_custom_csl_source"]) != "http://" && trim($settings["bib_custom_csl_source"]) != "") {
            $this->url = new Tx_ExtBibsonomyCsl_Url(null, $settings["bib_custom_csl_source"]);
        } else {
            //Builds Bibsonomy API URL using the flexform settings
            $this->url = new Tx_ExtBibsonomyCsl_Url($settings);
        }
                
        //fetches the JSON string 
        $jsonString = $this->getBibsonomyResponseBody($this->url);

        $this->listHash = md5($jsonString);
        
        //builds json object
        //$jsonHashMap = json_decode($jsonString);
        $jsonHashMap = JsonUtils::jsonDecode($jsonString);
        
        if ($jsonHashMap == null) {
            throw new Tx_ExtBibsonomyCsl_Domain_Exception_JsonDecodeException();
        }

        $publications = array();

        foreach ($jsonHashMap as $jsonObject) {

            try {
                
                $pub = $this->objectManager->create('Tx_ExtBibsonomyCsl_Domain_Model_Publication');
            } catch (Tx_Extbase_Object_Exception_WrongScopeException $e) {

                $pub = new Tx_ExtBibsonomyCsl_Domain_Model_Publication();
            }

            $intraHash = substr($jsonObject->id, 0, 32);
            
            $pub->setId($jsonObject->id);
            $pub->setType($jsonObject->type);
            
            $pub->setTitle($jsonObject->title);
            
            if(is_array($jsonObject->author)) {
                $pub->setAuthor(Tx_ExtBibsonomyCsl_Helper::concatAuthors($jsonObject->author));
            }
            
            $pub->setYear($jsonObject->issued->literal);
            $pub->setDocuments( is_array($jsonObject->documents) ? $jsonObject->documents : array() );
            $pub->setIntraHash($intraHash);
            
            if (!empty($jsonObject->URL)) {
                $pub->setUrl($jsonObject->URL);
            }

            $pub->setJsonSource(JsonUtils::jsonEncode($jsonObject));
            $publications[] = $pub;
        }

        return $publications;
    }

    /**
     * Fetches the JSON string after running the request with the given URL.
     * @param Tx_ExtBibsonomyCsl_Url $url
     * @return String jsonString
     */
    public function getBibsonomyResponseBody(Tx_ExtBibsonomyCsl_Url $url) {

        //creates request object
        $request = new Tx_ExtBibsonomyCsl_CurlHttpRequest($url);
        

        //gets response object
        $response = $request->send();
        if ($response === false) {
            throw new Tx_ExtBibsonomyCsl_Domain_Exception_HttpException(
            "HTTP Error. Maybe this happens because the server connection is blocked by a firewall.\n"
            . "Please contact your webmaster!", 14
            );
        }
        //returns body message of response
        return $response->getBody();
    }

    /**
     * returns url
     * @return Tx_ExtBibsonomyCsl_Url
     */
    public function getUrl() {
        
        return $this->url;
    }

    public function getListHash() {
        return $this->listHash;
    }
}
