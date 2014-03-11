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

/**
 * Represents a HTTP request. 
 * Dependency: cURL (PHP module)
 * @see http://php.net/book.curl.php
 * 
 * @uses Tx_ExtBibsonomyCsl_Url
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class Tx_ExtBibsonomyCsl_CurlHttpRequest {

    /**
     * URL of request
     * @var Tx_ExtBibsonomyCsl_Url 
     */
    protected $url;

    /**
     * Constructor
     * 
     * @param Tx_ExtBibsonomyCsl_BibsonomyApiUrl $url 
     */
    public function __construct(Tx_ExtBibsonomyCsl_Url $url) {

        $this->url = $url;
    }

    /**
     * Starting request process.
     * If pcntl_fork is available, it forks the request in an own process. 
     * 
     * @param boolean $fork
     * @param integer $sleep
     * @return Tx_ExtBibsonomyCsl_CurlHttpResponse|boolean returns a response object if request succeeded otherwise false;
     */
    public function send($fork = true, $sleep = 5) {

        $time = microtime(true);

        $expire = $time + $sleep;

        $status = null;

        if ($fork && function_exists('pcntl_fork')) {

            $pid = pcntl_fork();

            if ($pid == -1) {

                die('could not fork');
            } else if ($pid) {

                return $this->curl();
                pcntl_wait($status);
            } else {

                while (microtime(true) < $expire) {
                    sleep(0.5);
                }
                return false;
            }
        }
        return $this->curl();
    }

    /**
     * Executes the request with cURL, creates and returns a reponse object
     * 
     * @return Tx_ExtBibsonomyCsl_CurlHttpResponse the response 
     */
    protected function curl() {


        $ch = curl_init();

        $requestUrl = $this->url->getUrlWithoutAuth();
        
        curl_setopt($ch, CURLOPT_URL, $requestUrl);
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        //Auth Basic?
        if ($this->url->getAuthUser() && $this->url->getAuthPass()) {

            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, $this->url->getAuthUser() . ":" . $this->url->getAuthPass());
        }

        $responseBody = curl_exec($ch);

        $responseHeader = curl_getinfo($ch, CURLINFO_HEADER_OUT);
        $responseCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if($responseCode !== 0) {
            return new Tx_ExtBibsonomyCsl_CurlHttpResponse(
                $requestUrl, $responseBody, $responseHeader, $responseCode);
        }
        return false;
    }
    
    /**
     * Executes cURL request and receives file header to determine Content-Type
     * attribute.
     * 
     * @param Tx_ExtBibsonomyCsl_Url $url
     * @return string
     */
    protected function getMimeType(Tx_ExtBibsonomyCsl_Url $url) {
        $ret = "";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_NOBODY, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $results = split("\n", trim(curl_exec($ch)));
        foreach ($results as $line) {
            if (strtok($line, ':') == 'Content-Type') {
                $parts = explode(":", $line);
                $ret = trim($parts[1]);
                break;
            }
        }
        curl_close($ch);
        return $ret;
    }

}
