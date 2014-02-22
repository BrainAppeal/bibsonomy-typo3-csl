<?php

/* * *************************************************************
 *  Copyright notice
 *
 *  (c) 2012 Sebastian Boettger <boettger@cs.uni-kassel.de>, Knowledge and Data Engineering Group (University of Kassel)
 *  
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

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/Helper.php';
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/DocumentUrl.php';
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/CurlHttpRequestProxy.php';

/**
 * Action Controller for frontend plugin 'Bibsonomy Publication List'.
 * Contains an action to assign a list of publications and a compare method 
 * for sorting the list of publications
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 *
 */
class Tx_ExtBibsonomyCsl_Controller_DocumentController extends Tx_ExtBibsonomyCsl_Controller_AbstractActionController {

    /**
     * publicationRepository
     *
     * @var Tx_ExtBibsonomyCsl_Domain_Repository_DocumentRepository
     */
    protected $documentRepository;

    /**
     * injectDocumentRepository
     *
     * @param Tx_ExtBibsonomyCsl_Domain_Repository_DocumentRepository $documentRepository
     * @return void
     */
    public function injectDocumentRepository(
    Tx_ExtBibsonomyCsl_Domain_Repository_PublicationRepository $documentRepository) {

        $this->documentRepository = $documentRepository;
    }

    /**
     * @return void 
     */
    public function initializeAction() {
        if ($this->documentRepository == null) {
            $this->documentRepository = & t3lib_div::makeInstance('Tx_ExtBibsonomyCsl_Domain_Repository_DocumentRepository');
        }
    }

    /**
     * Assigns fetched documents of a given publication
     *
     * @return void
     */
    public function listAction() {
        global $GLOBALS;
        $documents = $this->documentRepository->fetchDocuments($this->settings);

        $this->view->assign('documents', $documents);

        $this->view->assign('host', $this->settings["bib_server"]);
        $GLOBALS['TSFE']->additionalHeaderData['ext_bibsonomy_csl'] = '<style type="text/css">' . "\n" . $this->settings['bib_css_attribute_for_list_item'] . "\n" . '</style>';
    }

    /**
     * 
     * @global array $GLOBALS
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     * @param string $preview
     */
    public function previewAction($intraHash, $fileName, $userName, $preview) {
        global $GLOBALS;
        
        //create document preview url for REST API
        $url = new Tx_ExtBibsonomyCsl_DocumentUrl($this->settings, $userName, $intraHash, $fileName, $preview);
        
        //create request proxy object
        $request = new Tx_ExtBibsonomyCsl_CurlHttpRequestProxy($url);
        
        //start proxy request
        $request->send();
        die;
    }
    
    /**
     * 
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     */
    public function downloadAction($intraHash, $fileName, $userName) {
        global $GLOBALS;
        
        //create document url for REST API without preview flag
        $url = new Tx_ExtBibsonomyCsl_Controller_DocumentController($this->settings, $userName, $intraHash, $fileName, false);

        //create request proxy object
        $request = new Tx_ExtBibsonomyCsl_CurlHttpRequestProxy($url);
        
        //start proxy request
        $request->send();
        die;
    }

}
