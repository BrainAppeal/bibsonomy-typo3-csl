<?php
namespace AcademicPuma\ExtBibsonomyCsl\Controller;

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

use \AcademicPuma\RestClient\Model\Posts;
use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

use \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet;
use \AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AbstractException;

use \AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use \AcademicPuma\ExtBibsonomyCsl\Lib\Url;

use \AcademicPuma\ExtBibsonomyCsl\Lib\PublicationComparator;
use \AcademicPuma\ExtBibsonomyCsl\Lib\PublicationTypeUtils;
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
class PublicationController extends DefaultActionController {

    /**
     *
     * @var array 
     */
    private $userDefinedTypeOrder;
    
    /**
     * publicationRepository
     *
     * @var \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\PublicationRepository
     */
    protected $publicationRepository;

    /**
     * citationStylesheetRepository
     *
     * @var \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\CitationStylesheetRepository
     */
    protected $citationStylesheetRepository;
    
    /**
     * injectPublicationRepository
     *
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\PublicationRepository $publicationRepository
     * @return void
     */
    public function injectPublicationRepository(\AcademicPuma\ExtBibsonomyCsl\Domain\Repository\PublicationRepository $publicationRepository) {

        $this->publicationRepository = $publicationRepository;
    }

    /**
     * 
     */
    public function initializeAction() {
        if ($this->publicationRepository == null) {
            /** 
             * @var \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\PublicationRepository
             */
            $this->publicationRepository = $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\PublicationRepository');
            
        }
    }

    private function prepareTypeOrder() {
            
        if (empty($this->userDefinedTypeOrder)) {

            if (!empty($this->settings['bib_type_order'])) {
                $this->userDefinedTypeOrder = explode(',', $this->settings['bib_type_order']);
            } else {
                $this->userDefinedTypeOrder = PublicationTypeUtils::$defaultTypeOrder;
            }
        }
    }
    
    /**
     * prepares type order and filters publications (grouping by type) or does 
     * pre-sorting (grouping by year). This function also transforms <code>$publicationlist</code> 
     * to an grouped array.
     * for instance:
     * <pre>
     * array(
     *   [2010] => array(
     *          [0] => pub1
     *          [1] => pub2)
     *   [2012] => array(
     *          [0] => pub4)
     *   [2014] => array(
     *          [0] => pub3
     *          [1] => pub5)
     * )
     * </pre>
     * 
     * @param array $publications un-grouped array
     */
    private function prepareGrouping(array &$publications) {
        
        //backward compatibility 
        if ( ! is_numeric($this->settings['bib_grouping'])) {
        
            switch ($this->settings['bib_grouping']) {
                case 'type':
                    $this->prepareTypeOrder();
                    //presorting type
                    $comparator = new PublicationComparator('type', null, $this->userDefinedTypeOrder);
                    usort($publications, array($comparator, "cmp"));
                    $this->filterPublicationsByType($publications);
                    break;
                case 'year_asc': //pre-sorting (asc) for year grouping
                    $comparator = new PublicationComparator('year', PublicationComparator::ORDER_ASC);
                    usort($publications, array($comparator, 'cmp'));
                    $this->transformToYearGroupedArray($publications);
                    break;
                case 'year_desc': //pre-sorting (desc) for year grouping
                default:
                    $comparator = new PublicationComparator('year', PublicationComparator::ORDER_DESC);
                    usort($publications, array($comparator, 'cmp'));
                    $this->transformToYearGroupedArray($publications);
            }
        } else { //transform old setting style to new setting style
            if ($this->settings['bib_sorting'] === 'type') {
                $this->prepareTypeOrder();
                //presorting type
                $comparator = new PublicationComparator('type', null, $this->userDefinedTypeOrder);
                usort($publications, array($comparator, "cmp"));
                $this->filterPublicationsByType($publications);
            } else if ($this->settings['bib_sorting'] === 'year') {
                
                if ($this->settings['bib_sorting_order'] === 'asc') {
                    $comparator = new PublicationComparator('year', PublicationComparator::ORDER_ASC);
                    usort($publications, array($comparator, 'cmp'));
                } else {
                    $comparator = new PublicationComparator('year', PublicationComparator::ORDER_DESC);
                    usort($publications, array($comparator, 'cmp'));
                }
                
                if($this->settings['bib_grouping']) {
                    $this->transformToYearGroupedArray($publications);
                } else {
                    $sublist = array();
                    $sublist[] = $publications; //create pseudo group
                    $publications = $sublist;
                }
            } else { //author and title
                if ($this->settings['bib_sorting_order'] === 'asc') {
                    $comparator = new PublicationComparator($this->settings['bib_sorting'], PublicationComparator::ORDER_ASC);
                    usort($publications, array($comparator, 'cmp'));
                } else {
                    $comparator = new PublicationComparator($this->settings['bib_sorting'], PublicationComparator::ORDER_DESC);
                    usort($publications, array($comparator, 'cmp'));
                }
                $sublist = array();
                $sublist[] = $publications; //create pseudo group
                $publications = $sublist;
            }
            
        }
    }
    
    /**
     * transforms publications list to multidimensional array:
     * 1st dimension represents the year of the data content
     * @param array $publications pre-sorted (by year) publication list
     */
    private function transformToYearGroupedArray(array &$publications) {
        $pubs = array();
        if(!empty($publications)) {
            $year = $publications[0]->getYear();
            foreach($publications as $pub) {
                if($pub->getYear() !== $year) {
                    $year = $pub->getYear();
                }
                $pubs[$year][] = $pub;
            }
            $publications = $pubs;
        }
    }
    
    /**
     * 
     * @param array $publications
     */
    private function filterPublicationsByType(array &$publications) {
            
        $filteredPublications = array();
        
        for($i = 0; $i < count($publications); ++$i) {
            $type = $publications[$i]->getType();
            if(in_array($type, $this->userDefinedTypeOrder)) {
                $filteredPublications[$type][] = $publications[$i];
            }
        }
        $publications = $filteredPublications;
        
    }
    
    private function getCitationStylesheet() {
        
        if (empty($this->settings["bib_ownstylesheet"])) {

            //$this->citationStylesheetRepository = GeneralUtility::makeInstance('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\CitationStylesheetRepository');
            $this->citationStylesheetRepository = $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\CitationStylesheetRepository');
            $stylesheetId = $this->settings['bib_stylesheet'];
            $citationStylesheet = $this->citationStylesheetRepository->findById($stylesheetId);
            
        } else {

            $citationStylesheet = Helper::createStylesheetObject($this->settings['bib_ownstylesheet']);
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
        
        return Url::initInstanceWithComponents($components);
    }

    /**
     *
     * @param \AcademicPuma\RestClient\Model\Posts $posts
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet|CitationStylesheet $citationStylesheet
     * @param string $listHash
     *
     * @internal param array $publications
     */
    private function viewAssignments(\AcademicPuma\RestClient\Model\Posts $posts, CitationStylesheet $citationStylesheet, $listHash) {
        
        $this->view->assign('settings', $this->settings);
        
        $this->view->assign('linkAbstract', $this->settings['bib_link_abstract']);
        $this->view->assign('linkBibtex', $this->settings['bib_link_bibtex']);
        $this->view->assign('linkEndnote', $this->settings['bib_link_endnote']);
        $this->view->assign('linkUrl', $this->settings['bib_link_url']);

        $this->view->assign('enableDetailsPage', $this->settings['enable_details_page']);
        $this->view->assign('detailsPageUid', $this->settings['details_page']);
        print_r($this->settings['enable_details_page']);
        print_r($this->settings['details_page']);

        $this->view->assign('linkDocument', strpos($this->settings['bib_link_doc'], 'link') !== false);
        $this->view->assign('thumbDocument', strpos($this->settings['bib_link_doc'], 'thumb') !== false);

        $sr = $this->settings['bib_sorting'];
        $gr = $this->settings['bib_grouping'];
        
        if( ! is_numeric($gr)) {
            $this->view->assign('grouping', $this->settings['bib_grouping']);
        } else if ( ($gr == 1 || $sr === 'type') ) {
            $this->view->assign('oldGrouping', 1);
            
            if($sr != 'title' && $sr != 'author') {
                $this->view->assign('oldGroupingType', $sr);
            }
        }
        
        $this->view->assign(
            'displayJumpLabels', ($this->settings['bib_display_anchors'] && $this->settings['bib_grouping'])
        );

        $this->view->assign('posts', $posts);
        $this->view->assign('listHash', $listHash);
        $this->view->assign('citationStylesheet', $citationStylesheet);
        $this->view->assign('host', $this->settings['bib_server']);
        $this->view->assign('extpath', ExtensionManagementUtility::siteRelPath($this->request->getControllerExtensionKey()));
        $this->view->assign('renderLanguage', $this->settings['bib_language'] ? $this->settings['bib_language'] : 'en');

    }
    
    private function addAdditionalHeaderData() {
        
        $this->response->addAdditionalHeaderData('<script type="text/javascript">loadingImg = "'.ExtensionManagementUtility::siteRelPath($this->request->getControllerExtensionKey()) .'Resources/Public/Icons/loading.gif";</script>');
        
        $this->response->addAdditionalHeaderData('<script type="text/javascript" src="' . ExtensionManagementUtility::siteRelPath($this->request->getControllerExtensionKey()) . 'Resources/Public/Scripts/tx_extbibsonomycsl.js" /></script>');
        $this->response->addAdditionalHeaderData('<script type="text/javascript" src="' . ExtensionManagementUtility::siteRelPath($this->request->getControllerExtensionKey()) . 'Resources/Public/Scripts/tooltip.js" /></script>');
        
        //appending style in html head
        $this->response->addAdditionalHeaderData('<link type="text/css" rel="stylesheet" href="' . ExtensionManagementUtility::siteRelPath($this->request->getControllerExtensionKey()) . 'Resources/Public/Styles/tx_extbibsonomycsl.css" />');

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

        /** @var Posts $posts $posts */
        $posts = $this->publicationRepository->fetchPosts($this->settings);
        
        $listHash = $this->publicationRepository->getListHash();

        //initialize sorter
        /*
        $sorter = new PublicationComparator(
                $this->settings['bib_sorting'], 
                $this->settings['bib_sorting_order'] === 'asc' ? PublicationComparator::ORDER_ASC : PublicationComparator::ORDER_DESC
        );
        
        if($this->settings['bib_grouping'] !== 'none') {
            $this->prepareGrouping($publications);
            
            // sort within sublists of groups
            $groups = array_keys($publications); //get groups
            foreach($groups as $group) {
                $sublist = $publications[$group];
                usort($sublist, array($sorter, 'cmp'));
                $publications[$group] = $sublist;
            }
            
        } else {
            usort($publications, array($sorter, "cmp"));
            $sublist = array();
            $sublist[] = $publications; //create pseudo group
            $publications = $sublist;
        }
        */
        $citationStylesheet = $this->getCitationStylesheet();

        $this->viewAssignments($posts, $citationStylesheet, $listHash);
        
        $this->addAdditionalHeaderData();
    }

    /**
     * @param string $userName
     * @param string $intraHash
     */
    public function detailsAction($userName, $intraHash) {
        $this->settings['bib_login_name'] = "seboettg";
        $this->settings['bib_api_key'] = "b25c95aa52b8183f5c42f3e1429be2a3";
        $this->settings["bib_server"] = "http://puma.uni-kassel.de";
        $post = $this->publicationRepository->findByUserAndId($userName, $intraHash, $this->settings);
        $this->view->assign('post', $post);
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
            
        } catch(AbstractException $e) {
            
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
            
        } catch(AbstractException $e) {
            
            $e->debug();
        }
        
        print '<textarea rows="10" style="width:100%;">'.$endnote.'</textarea>';
        die;
    }

}
