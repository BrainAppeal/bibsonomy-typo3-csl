<?php

/***************************************************************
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
 ************************************************************** */

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/Helper.php';
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/PublicationTypeUtils.php';
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/Url.php';
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/citeproc-php/CiteProc.php';
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/BibTeXUtils.php';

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
class Tx_ExtBibsonomyCsl_Controller_PublicationController extends Tx_ExtBibsonomyCsl_Controller_AbstractActionController {

    /**
     *
     * @var array 
     */
    private $userDefinedTypeOrder;
    
    /**
     * publicationRepository
     *
     * @var Tx_ExtBibsonomyCsl_Domain_Repository_PublicationRepository
     */
    protected $publicationRepository;

    /**
     * citationStylesheetRepository
     *
     * @var Tx_ExtBibsonomyCsl_Domain_Repository_CitationStylesheetRepository
     */
    protected $citationStylesheetRepository;
    
    /**
     * injectPublicationRepository
     *
     * @param Tx_ExtBibsonomyCsl_Domain_Repository_PublicationRepository $publicationRepository
     * @return void
     */
    public function injectPublicationRepository(
    Tx_ExtBibsonomyCsl_Domain_Repository_PublicationRepository $publicationRepository) {

        $this->publicationRepository = $publicationRepository;
    }

    /**
     * @return void 
     */
    public function initializeAction() {
        if ($this->publicationRepository == null) {
            $this->publicationRepository = & t3lib_div::makeInstance('Tx_ExtBibsonomyCsl_Domain_Repository_PublicationRepository');
        }
        

    }

    private function prepareTypeOrder(array &$publications) {
        
        if($this->settings['bib_sorting'] === 'type') {
            
            if (empty($this->userDefinedTypeOrder)) {
            
                if (!empty($this->settings['bib_type_order'])) {
                    $this->userDefinedTypeOrder = explode(',', $this->settings['bib_type_order']);
                } else {
                    $this->userDefinedTypeOrder = Tx_ExtBibsonomyCsl_PublicationTypeUtils::$defaultTypeOrder;
                }
            }
        }
    }
    
    private function filterPublications(array &$publications) {
        
        if($this->settings['bib_sorting'] === 'type') {
            
            $filteredPublications = array();
            
            for($i = 0; $i < count($publications); ++$i) {
                $pub = $publications[$i];
                if(in_array($pub->getType(), $this->userDefinedTypeOrder)) {
                    $filteredPublications[] = $publications[$i];
                }
            }
            
            $publications = $filteredPublications;
        }
    }
    
    private function getCitationStylesheet() {
        
        if (trim($this->settings["bib_ownstylesheet"]) == "") {

            $this->citationStylesheetRepository = & t3lib_div::makeInstance('Tx_ExtBibsonomyCsl_Domain_Repository_CitationStylesheetRepository');
            $stylesheetId = $this->settings['bib_stylesheet'];
            $citationStylesheet = $this->citationStylesheetRepository->findById($stylesheetId);
            
        } else {

            $citationStylesheet = Tx_ExtBibsonomyCsl_Helper::createStylesheetObject($this->settings['bib_ownstylesheet']);
        }
        
        return $citationStylesheet;
    }
    
    
    private function buildExportUrl($userName, $intraHash, $format) {
        
        $components = parse_url($this->settings['bib_server']);
        
        //set user/pass for authentication
        $components['user'] = $this->settings['bib_login_name'];
        $components['pass'] = $this->settings['bib_api_key'];

        //set path to api
        $components['path'] = '/api/users/'.urldecode($userName).'/posts/'.$intraHash;
        
        $qry = array();
        $qry['format'] = $format;
        $qry['resourcetype'] = 'bibtex';
        
        $components['query'] = http_build_query($qry);
        
        return Tx_ExtBibsonomyCsl_Url::initInstanceWithComponents($components);
    }
    
    private function viewAssignments($publications, $citationStylesheet) {
        
        $this->view->assign('settings', $this->settings);
        
        $this->view->assign('linkAbstract', $this->settings['bib_link_abstract']);
        $this->view->assign('linkBibtex', $this->settings['bib_link_bibtex']);
        $this->view->assign('linkEndnote', $this->settings['bib_link_endnote']);
        $this->view->assign('linkUrl', $this->settings['bib_link_url']);
        $this->view->assign('linkDocument', strpos($this->settings['bib_link_doc'], 'link') !== false);
        $this->view->assign('thumbDocument', strpos($this->settings['bib_link_doc'], 'thumb') !== false);
        
        $this->view->assign(
                'grouping', 
                    strpos($this->settings['bib_sorting'], 'year') !== false && 
                    (
                        $this->settings['bib_grouping'] || 
                        strpos($this->settings['bib_sorting'], 'group') //setup fall back hack, for users who used version 1.3.0
                    )
        );
        $this->view->assign('groupingType', strpos($this->settings['bib_sorting'], 'type') !== false);
        
        $this->view->assign(
                'displayJumpLabels', 
                    strpos($this->settings['bib_sorting'], 'year') !== false && 
                    (
                        $this->settings['bib_display_anchors'] || 
                        strpos($this->settings['bib_sorting'], 'jump') //setup fall back hack, for users who used version 1.3.0
                    )
        );

        $this->view->assign('publications', $publications);
        $this->view->assign('citationStylesheet', $citationStylesheet);
        $this->view->assign('host', $this->settings['bib_server']);
        $this->view->assign('extpath', t3lib_extMgm::siteRelPath($this->request->getControllerExtensionKey()));
    }
    
    private function addAdditionalHeaderData() {
        
        $this->response->addAdditionalHeaderData('<script type="text/javascript">loadingImg = "'.t3lib_extMgm::siteRelPath($this->request->getControllerExtensionKey()) .'Resources/Public/Icons/loading.gif";</script>');
        
        $this->response->addAdditionalHeaderData('<script type="text/javascript" src="' . t3lib_extMgm::siteRelPath($this->request->getControllerExtensionKey()) . 'Resources/Public/Scripts/tx_extbibsonomycsl.js" /></script>');
        $this->response->addAdditionalHeaderData('<script type="text/javascript" src="' . t3lib_extMgm::siteRelPath($this->request->getControllerExtensionKey()) . 'Resources/Public/Scripts/tooltip.js" /></script>');
        
        //appending style in html head
        $this->response->addAdditionalHeaderData('<link type="text/css" rel="stylesheet" href="' . t3lib_extMgm::siteRelPath($this->request->getControllerExtensionKey()) . 'Resources/Public/Styles/tx_extbibsonomycsl.css" />');

        //appending custom style in html head
        $this->response->addAdditionalHeaderData('<style type="text/css">' . "\n" . $this->settings['bib_css_attribute_for_list_item'] . "\n" . '</style>');
    }
    
    /**
     * Assigns fetched publications to view.
     *
     * @return void
     */
    public function listAction() {
        global $GLOBALS;
        
        $publications = $this->publicationRepository->fetchPublications($this->settings);
        
        $this->prepareTypeOrder($publications);
        
        $this->filterPublications($publications);
        
        usort($publications, 'self::cmp');
        
        $citationStylesheet = $this->getCitationStylesheet();

        $this->viewAssignments($publications, $citationStylesheet);
        
        $this->addAdditionalHeaderData();
    }
    
    /**
     * for ajax request. renders and prints out BibTeX formatted style in a textarea
     * 
     * @param string $userName
     * @param string $intraHash
     */
    public function bibtexAction($userName, $intraHash) {
        
        try {
            $url = $this->buildExportUrl($userName, $intraHash, 'bibtex');
            $bibtex = $this->publicationRepository->getBibsonomyResponseBody($url);
            
        } catch(Tx_ExtBibsonomyCsl_Domain_Exception_AbstractException $e) {
            
            $e->debug();
        }
        
        print '<textarea rows="10" style="width:100%;">'.$bibtex.'</textarea>';
        die;
    }
    
    /**
     * for ajax request. renders and prints out Endnote formatted style in a textarea
     * 
     * @param string $userName
     * @param string $intraHash
     */
    public function endnoteAction($userName, $intraHash) {

        try {
            $url = $this->buildExportUrl($userName, $intraHash, 'endnote');
            $endnote = $this->publicationRepository->getBibsonomyResponseBody($url);
            
        } catch(Tx_ExtBibsonomyCsl_Domain_Exception_AbstractException $e) {
            
            $e->debug();
        }
        
        print '<textarea rows="10" style="width:100%;">'.$endnote.'</textarea>';
        die;
    }
    
    /**
     * compare function for php sorting function
     *
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $a
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $b
     * @return int 
     */
    public function cmp(Tx_ExtBibsonomyCsl_Domain_Model_Publication $a, Tx_ExtBibsonomyCsl_Domain_Model_Publication $b) {

        if ($this->settings['bib_sorting'] == "") {
            return 0;
        }
        
        //year / year-group / year-group-jump
        if (strpos($this->settings['bib_sorting'], "year") !== false) {
            return $this->cmpYear($a, $b);
            
        //author
        } elseif ($this->settings['bib_sorting'] === "author") {
            return ($this->settings['bib_sorting_order'] == "asc") ? $a->cmpAuthor($b) : (-1) * $a->cmpAuthor($b);
            
        //title
        } elseif ($this->settings['bib_sorting'] === "title") {
            return ($this->settings['bib_sorting_order'] == "asc") ? $a->cmpTitle($b) : (-1) * $a->cmpTitle($b);
        
        //else type
        } else {

            return $a->cmpType($b, $this->userDefinedTypeOrder);
        }
    }

    public function cmpYear(Tx_ExtBibsonomyCsl_Domain_Model_Publication $a, Tx_ExtBibsonomyCsl_Domain_Model_Publication $b) {
        return ($this->settings['bib_sorting_order'] == "asc") ? $a->cmpYear($b) : (-1) * $a->cmpYear($b);
    }
}
