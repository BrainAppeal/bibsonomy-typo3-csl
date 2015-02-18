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

use \Academicpuma\ExtBibsonomyCsl\Lib\DocumentUrl as DocumentUrl;
use \Academicpuma\ExtBibsonomyCsl\Lib\CurlHttpRequestProxy as CurlHttpRequestProxy;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 * 
 */
class DocumentRepository extends Repository {

    /**
     *
     * @var \AcdemicPuma\ExtBibsonomyCsl\Lib\Url 
     */
    protected $url;

    /**
     * 
     * @param array $settings
     * @param string $userName
     * @param string $intraHash
     * @param string $fileName
     * @param string $preview
     */
    public function getImage($settings, $userName, $intraHash, $fileName, $preview) {
        //create document preview url for REST API
        $url = new DocumentUrl($settings, $userName, $intraHash, $fileName, $preview);
        
        //create request proxy object
        $request = new CurlHttpRequestProxy($url);
        
        //start proxy request
        $request->send();
        exit();
    }

    /**
     * 
     * @param array $settings
     * @param string $userName
     * @param string $intraHash
     * @param string $fileName
     */
    public function getDownload($settings, $userName, $intraHash, $fileName) {
        
        //create document url for REST API without preview flag
        $url = new DocumentUrl($settings, $userName, $intraHash, $fileName, false);

        //create request proxy object
        $request = new CurlHttpRequestProxy($url);
        
        //start proxy request
        $request->send();
        exit();
    }
}
