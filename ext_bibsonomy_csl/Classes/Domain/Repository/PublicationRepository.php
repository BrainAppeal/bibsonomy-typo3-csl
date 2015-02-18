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

use \TYPO3\CMS\Extbase\Persistence\Repository as Repository;

use \Academicpuma\ExtBibsonomyCsl\Domain\Model\Publication as Publication;
use \Academicpuma\ExtBibsonomyCsl\Lib\Url as Url;
use \Academicpuma\ExtBibsonomyCsl\Lib\JsonUtils as JsonUtils;
use \Academicpuma\ExtBibsonomyCsl\Lib\CurlHttpRequest as CurlHttpRequest;
use \Academicpuma\ExtBibsonomyCsl\Lib\Helper as Helper;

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
     *
     * @var AcdemicPuma\ExtBibsonomyCsl\Lib\Url 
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
     * @return array
     */
    public function fetchPublications($settings) {

        if (trim($settings["bib_custom_csl_source"]) != "http://" && trim($settings["bib_custom_csl_source"]) != "") {
            $this->url = new Url(null, $settings["bib_custom_csl_source"]);
        } else {
            //Builds Bibsonomy API URL using the flexform settings
            $this->url = new Url($settings);
        }
                
        //fetches the JSON string 
        $jsonString = $this->getBibsonomyResponseBody($this->url);

        $this->listHash = md5($jsonString);
        
        //builds json object
        //$jsonHashMap = json_decode($jsonString);
        $jsonHashMap = JsonUtils::jsonDecode($jsonString);
        
        if ($jsonHashMap == null) {
            throw new \Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonDecodeException();
        }

        $publications = array();

        foreach ($jsonHashMap as $jsonObject) {

            try {
                
                $pub = $this->objectManager->create('\\Academicpuma\\ExtBibsonomyCsl\\Domain\\Model\\Publication');
            } catch (\TYPO3\CMS\Extbase\Object\Exception\WrongScopeException $e) {

                $pub = new Publication();
            }

            $intraHash = substr($jsonObject->id, 0, 32);
            
            $pub->setId($jsonObject->id);
            $pub->setType($jsonObject->type);
            
            $pub->setTitle($jsonObject->title);
            
            if(is_array($jsonObject->author)) {
                $pub->setAuthor(Helper::concatAuthors($jsonObject->author));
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
     * @param \Academicpuma\ExtBibsonomyCsl\Lib\Url $url
     * @return String jsonString
     */
    public function getBibsonomyResponseBody(Url $url) {

        //creates request object
        $request = new CurlHttpRequest($url);
        

        //gets response object
        $response = $request->send();
        if ($response === false) {
            throw new \Academicpuma\ExtBibsonomyCsl\Domain\Exception\HttpException(
                "HTTP Error. Maybe this happens because the server connection is blocked by a firewall.\n"
                . "Please contact your webmaster!", 14
            );
        }
        //returns body message of response
        return $response->getBody();
    }

    /**
     * returns url
     * @return \Academicpuma\ExtBibsonomyCsl\Lib\Url
     */
    public function getUrl() {
        
        return $this->url;
    }

    public function getListHash() {
        return $this->listHash;
    }
}
