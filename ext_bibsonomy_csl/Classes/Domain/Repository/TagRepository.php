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
use \TYPO3\CMS\Extbase\Object\Exception\WrongScopeException as WrongScopeException;

use \Academicpuma\ExtBibsonomyCsl\Lib\Url as Url;
use \Academicpuma\ExtBibsonomyCsl\Lib\CurlHttpRequest as CurlHttpRequest;
use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\HttpException as HttpException;
use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonDecodeException as JsonDecodeException;
use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException as AuthenticationException;
/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 * 
 */
class TagRepository extends Repository {

    /**
     *
     * @var Tx_ExtBibsonomyCsl_Url 
     */
    protected $url;

    /**
     * Fetches publications from Bibsonomy API, depending on the settings of the 
     * front-end plugin.
     * 
     * @param array $settings
     * @return array<\Academicpuma\ExtBibsonomyCsl\Domain\Model\Tag>
     */
    public function fetchTags($settings) {

        $components = parse_url($settings["bib_tag_server"]);
        $components["user"] = $settings["bib_tag_login_name"];
        $components["pass"] = $settings["bib_tag_api_key"];
        
        $components["path"] = "/api/tags";
        $qry = array();
        
        //related?
        $tags = trim($settings['bib_tags']);
        if(!empty($tags)) {
            
            $tags_array = explode(" ", $tags);
            $i = 0;
            foreach($tags_array as $tag) {
                $l .= trim($tag);
                
                if($i < count($tags_array)-1) {
                    $l .= ' ';
                }
            } 
            
            $components["path"] .= "/$l";
            $qry['relation'] = "related";  
        }
        
        if (!empty($settings["bib_tag_content_value"])) {
            $qry[$settings["bib_tag_content_key"]] = $settings["bib_tag_content_value"];
        } else {
            throw new HttpException("Inaccurate API request: missing user name in API request.", 13);
        }

        $qry["end"] = $settings["bib_tag_maxcount"];
        $qry["order"] = "frequency";
        $qry["format"] = "json";

        $components["query"] = http_build_query($qry);

        $url = Url::initInstanceWithComponents($components);
        //fetches the JSON string
        try {
            $jsonString = $this->getBibsonomyJsonString($url);
        } catch(AbstractException $e) {
            throw $e;
        }
        //builds json object
        $tags_summit = json_decode($jsonString);

        if ($tags_summit == null) {
            throw new JsonDecodeException("No valid JSON string to render tag cloud.");
        }

        if ($tags_summit->error) {
            if (strpos($tags_summit->error, 'Authentication failure') !== false) {
                throw new AuthenticationException();
            }
        }
        
        $tags = array();
        $taglist = $tags_summit->tags->tag;
        
        //get array of blacklist tags
        $blacklist = explode(" ", $settings["bib_blacklist_tags"]);

        foreach ($taglist as $jsonObject) {
            
            //filter blacklist tags
            if( ! in_array($jsonObject->name, $blacklist)) {
                
                try {
                    $tag = $this->objectManager->create('Academicpuma\\ExtBibsonomyCsl\\Domain\\Model\\Tag');
                } catch (WrongScopeException $e) {
                    $tag = new Tag();
                }
                
                $tag->setHref($jsonObject->href);
                $tag->setName(htmlspecialchars($jsonObject->name));

                $tag->setUrl($settings["bib_tag_server"] . $settings["bib_tag_content_key"] . "/" . $settings["bib_tag_content_value"] . "/" . $jsonObject->name);
                $tag->setUsercount($jsonObject->usercount);
                $tag->setGlobalcount($jsonObject->globalcount);
                $tags[] = $tag;
            }
        }

        return $tags;
    }

    /**
     * Fetches the JSON string after running the request with the given URL.
     * @param string $url
     * @return String jsonString
     */
    protected function getBibsonomyJsonString($url) {

        //creates request object
        $request = new CurlHttpRequest($url);

        //gets response object
        $response = $request->send();

        if ($response === false) {
            throw new HttpException(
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

}
