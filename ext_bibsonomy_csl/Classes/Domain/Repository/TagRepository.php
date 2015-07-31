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

namespace Academicpuma\ExtBibsonomyCsl\Domain\Repository;
require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl').'vendor/autoload.php';

use AcademicPuma\RestClient\Accessor\BasicAuthAccessor;
use AcademicPuma\RestClient\Config\TagOrder;
use AcademicPuma\RestClient\Config\TagRelation;
use AcademicPuma\RestClient\Model\Tag;
use AcademicPuma\RestClient\Model\Tags;
use AcademicPuma\RestClient\RESTClient;
use \TYPO3\CMS\Extbase\Persistence\Repository;

use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException;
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
     * Fetches publications from Bibsonomy API, depending on the settings of the
     * front-end plugin.
     *
     * @param array $settings
     *
     * @return Tags
     * @throws AuthenticationException
     */
    public function fetchTags($settings) {

        $restClient = $this->initializeClient($settings);

        list($grouping, $groupingName, $settings, $relatedTags, $limit, $order) = $this->initializeParameters($settings);

        /** @var Tags  $tagList */
        $tagList = null;

        if (!empty($relatedTags)) {

            $restClient->getTagRelation($grouping, $groupingName, TagRelation::RELATED, $relatedTags, $order, 0, $limit);
            $tagList = $restClient->model();

        } else {

            $restClient->getTags($grouping, $groupingName, '', $order, 0, $limit);
            $tagList = $restClient->model();
        }

        //get array of blacklist tags
        $blacklist = explode(" ", $settings["bib_blacklist_tags"]);

        $this->filterTags($tagList, $blacklist);

        return $tagList;
    }

    /**
     * @param $settings
     *
     * @return RESTClient
     * @throws AuthenticationException
     */
    private function initializeClient($settings) {

        if ($settings["bib_tag_login_name"] == "" || $settings["bib_tag_api_key"] == "") {
            throw new AuthenticationException("User name or API key for REST API was not set.");
        }

        // Initialize RESTClient
        $accessor = new BasicAuthAccessor($settings["bib_tag_server"], $settings["bib_tag_login_name"],
                                          $settings["bib_tag_api_key"]);
        $restClient = new RESTClient($accessor);

        return $restClient;
    }

    /**
     * @param array $settings
     *
     * @return array
     */
    private function initializeParameters(array $settings) {

        $grouping = $settings["bib_tag_content_key"];
        $groupingName = $settings["bib_tag_content_value"];
        $relatedTags = [];

        //related?
        if (!empty($settings['bib_tags'])) {
            $relatedTags = explode(" ", trim($settings['bib_tags']));
        }

        $limit = $settings["bib_tag_maxcount"];
        $order = TagOrder::FREQUENCY;

        return array($grouping, $groupingName, $settings, $relatedTags, $limit, $order);
    }

    /**
     * @param Tags  $tagList
     * @param array $blacklist
     */
    private function filterTags(Tags $tagList, array $blacklist) {

        for ($i = 0; $i < $tagList->count(); ++$i) {

            /** @var Tag $tagItem */
            $tagItem = $tagList[$i];

            //filter blacklist tags
            if (in_array($tagItem->getName(), $blacklist)) {
                $tagList->remove($i);
            }
        }
    }
}
