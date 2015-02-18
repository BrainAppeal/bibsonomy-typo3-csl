<?php
namespace Academicpuma\ExtBibsonomyCsl\Lib;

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
 * Represents a HTTP proxy request. 
 * Dependency: cURL
 * @see http://php.net/book.curl.php
 * 
 * @uses \Academicpuma\ExtBibsonomyCsl\Lib\Url
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class CurlHttpRequestProxy extends CurlHttpRequest {

    
    /**
     * Constructor
     * 
     * @param Tx_ExtBibsonomyCsl_BibsonomyDocumentUrl $url 
     */
    public function __construct(DocumentUrl $url) {
        
        parent::__construct($url);
    }
    
    /**
     * Executes the an request with cURL.
     * @return \Academicpuma\ExtBibsonomyCsl\Lib\CurlHttpResponse the response 
     */
    protected function curl() {

        $requestUrl = $this->url->getUrlWithoutAuth();
        
        if($this->url->getPreview() === false) {
            $mime = MimeTypeMapper::getMimeType($this->url->getFileName());
        } else {
            $mime = MimeTypeMapper::$contentTypeMap['jpg'];
        }

        header("Content-Type: $mime");
        
        //Download ?
        if($this->url->getPreview() === false) {
            header("Content-Disposition: attachment; filename=" . $this->url->getFileName());
        }
        
        $ch = curl_init();
        //curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_URL, $requestUrl);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $this->url->getAuthUser() . ":" . $this->url->getAuthPass());
        
        curl_exec($ch);
        curl_close($ch);
    }
}
