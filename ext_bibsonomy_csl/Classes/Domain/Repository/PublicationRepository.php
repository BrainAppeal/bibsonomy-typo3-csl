<?php

/*
 *  PUMA/BibSonomy CSL (ext_bibsonomy_csl) is a TYPO3 extension which
 *  enables users to render publication lists from PUMA or BibSonomy in
 *  various styles.
 *
 *  Copyright notice
 *  (c) 2015 Sebastian Böttger <seboettg@gmail.com>
 *
 *  HothoData GmbH (http://www.academic-puma.de)
 *  Knowledge and Data Engineering Group (University of Kassel)
 *
 *  All rights reserved
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace AcademicPuma\ExtBibsonomyCsl\Domain\Repository;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl') . 'vendor/autoload.php';

use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\BadResponseException;
use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use AcademicPuma\ExtBibsonomyCsl\Log\Logger;
use AcademicPuma\RestClient\Accessor\Accessor;
use AcademicPuma\RestClient\Config\Resourcetype;
use AcademicPuma\RestClient\Model\Posts;
use TYPO3\CMS\Extbase\Persistence\Repository;
use AcademicPuma\RestClient\RESTClient;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 *
 */
class PublicationRepository extends Repository
{

    const POST_COUNT_LIMIT = 250;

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
     * @param Accessor $accessor
     *
     * @return array
     * @throws BadResponseException
     * @throws \Exception
     */
    public function fetchPosts($settings, $accessor)
    {

        $confArray = unserialize($GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl']);
        $debug     = $confArray['enableDebugLog'];

        /** @var \TYPO3\CMS\Core\Log\Logger $logger */
        $logger = Logger::getLogger(__CLASS__);

        // Convert string to bool.
        $sslVerify = ($settings['ssl_verify'] === 'true');

        if ($settings['ssl_verify'] != 'path') {
            $this->restClient = new RESTClient($accessor, ['verify' => $sslVerify]);
        } else {
            $this->restClient = new RESTClient($accessor, ['verify' => $settings['ssl_ca_path']]);
        }

        $grouping = $groupingName = $search = "";
        $tags = [];
        $limit = 0;

        if (!empty($settings["bib_content_value"])) {
            $grouping     = $settings["bib_content_key"];
            $groupingName = $settings["bib_content_value"];
        }

        if (!empty($settings["bib_tags"])) {
            $tags = explode(" ", $settings["bib_tags"]);
        }

        // exclude content with tags
        // prepends sys:not: to the tags
        if (!empty($settings['bib_unselect_tags'])) {
            $bTags = explode(" ", trim($settings['bib_unselect_tags']));
            foreach ($bTags as $btag) {
                $tags[] = 'sys:not:' . trim(filter_var($btag, FILTER_SANITIZE_URL));
            }
        }

        if (!empty($settings["bib_search"])) {
            $search = filter_var($settings["bib_search"], FILTER_SANITIZE_ENCODED);
        }

        if (!empty($settings["bib_maxcount"])) {
            $limit = filter_var($settings["bib_maxcount"], FILTER_SANITIZE_NUMBER_INT);
        }

        $resourceType = Resourcetype::BIBTEX;
        try {
            $resArr = [];

            if ($limit > self::POST_COUNT_LIMIT) {
                for ($i = 1; ($i * self::POST_COUNT_LIMIT) <= $limit + self::POST_COUNT_LIMIT; ++$i) {
                    $start = ($i - 1) * self::POST_COUNT_LIMIT;
                    $end   = $start + self::POST_COUNT_LIMIT;
                    if ($end > $limit) {
                        $end = $limit;
                    }
                    $this->restClient = new RESTClient($accessor);
                    $this->restClient->getPosts($resourceType, $grouping, $groupingName, $tags, "", $search, "xml",
                        $start, $end);
                    $resArr = array_merge($resArr, $this->restClient->model($settings['curly_braces'], $settings['bibtex_cleaning'])->toArray());
                }
            } else {
                $this->restClient->getPosts($resourceType, $grouping, $groupingName, $tags, "", $search, "xml", 0,
                    $limit);
                $resArr = $this->restClient->model($settings['curly_braces'], $settings['bibtex_cleaning'])->toArray();
            }

            if ($debug) {
                $logger->debug('Fetching posts from. ' . $this->restClient->getQuery()->getUrl() . ' with settings ',
                    $settings);
                $logger->debug('Accessor: ', ['baseUrl' => $accessor->getClient()->getBaseUrl()]);
            }

            $result = new Posts($resArr);

        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            $logger->error('Exception while fetching posts from ' . $this->restClient->getQuery()->getUrl());
            $logger->error('Error ' . $e->getMessage());
            $logger->error('Error', $e->getTrace());

            $statusCode = $e->getResponse()->getStatusCode();

            if ($statusCode == 401) {
                throw new BadResponseException('User credentials not valid. ' . $e->getMessage(), $e->getCode(), $e);
            } else if ($statusCode == 404) {
                throw new BadResponseException('Resource not found. ' . $e->getMessage(), $e->getCode(), $e);
            } else {
                throw $e;
            }
        } catch (\Exception $e) {
            $logger->error('Exception while fetching posts from ' . $this->restClient->getQuery()->getUrl());
            $logger->error('Error ' . $e->getMessage());
            $logger->error('Error', $e->getTrace());

            throw $e;
        }

        return $result;
    }

    public function getListHash()
    {

        if (empty($this->listHash)) {
            $this->listHash = Helper::generateListHash($this->restClient->model());
        }

        return $this->listHash;
    }

    /**
     * @param string $userName
     * @param string $intraHash
     * @param Accessor $accessor
     *
     * @return \AcademicPuma\RestClient\Model\Post
     * @throws \TYPO3\CMS\Extbase\Exception
     */
    public function findByUserAndHash($userName, $intraHash, Accessor $accessor)
    {

        // Initialize RESTClient
        $this->restClient = new RESTClient($accessor);
        try {
            $this->restClient->getPostDetails($userName, $intraHash);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            throw new BadResponseException('HTTP Client error occurred: ' . $e->getMessage(), $e->getCode(), $e);
        }

        return $this->restClient->model();

    }
}
