<?php
namespace AcademicPuma\ExtBibsonomyCsl\Controller;

/***************************************************************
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
 ************************************************************** */

use AcademicPuma\RestClient\Exceptions\FileNotFoundException;
use AcademicPuma\RestClient\Renderer\XMLModelRenderer;
use AcademicPuma\RestClient\Renderer\XMLModelUnserializer;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use \TYPO3\CMS\Extbase;
use \TYPO3\CMS\Core\Utility\GeneralUtility;
use \AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet;
use \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\CitationStylesheetRepository;
use TYPO3\CMS\Extbase\Persistence\Generic\Exception\RepositoryException;

/**
 * Controller for backend actions
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class BackendController extends DefaultActionController {

    protected $pageId;

    /**
     * json formatted data for rendering an example
     */

    public static $examplePubs = array(
        '{"DOI":"","ISBN":"","URL":"","abstract":"","author":[{"family":"Heisenberg","given":"Werner"}],"citation-label":"heisenberg1985quantentheoretische","container-title":"Original Scientific Papers Wissenschaftliche Originalarbeiten","documents":[],"edition":"","editor":[],"event-place":"","id":"f61f868916df2dedc6444af6bc65433eseboettg","issue":"","issued":{"date-parts":[["1985"]],"literal":"1985"},"note":"","number":"","number-of-pages":"382--396","page":"382--396","page-first":"382--396","publisher":"Springer","publisher-place":"","title":"Über quantentheoretische Umdeutung kinematischer und mechanischer Beziehungen","type":"chapter","volume":""}',
        '{"DOI":"","ISBN":"","URL":"","abstract":"","author":[{"family":"Habermas","given":"Jürgen"},{"family":"Luhmann","given":"Niklas"}],"citation-label":"habermas1971theorie","container-title":"","documents":[],"edition":"","editor":[],"event-place":"","id":"e57618e9ec4529a20cf77e932698b02bseboettg","issue":"","issued":{"date-parts":[["1971"]],"literal":"1971"},"note":"","number":"","page":"","publisher":"Suhrkamp","publisher-place":"","title":"Theorie der Gesellschaft oder Sozialtechnologie","type":"book","volume":"1"}',
        '{"DOI":"","ISBN":"","URL":"","abstract":"","author":[{"family":"Page","given":"Lawrence"},{"family":"Brin","given":"Sergey"},{"family":"Motwani","given":"Rajeev"},{"family":"Winograd","given":"Terry"}],"citation-label":"page1999pagerank","container-title":"","documents":[],"edition":"","editor":[],"event-place":"","id":"4ea699c23cf83d0ddfe6832c93745f46seboettg","issue":"","issued":{"date-parts":[["1999"]],"literal":"1999"},"note":"","number":"","page":"","publisher":"Stanford InfoLab","publisher-place":"","title":"The PageRank citation ranking: Bringing order to the web.","type":"article-journal","volume":""}'
    );

    /**
     * Repository for Citation Stylesheets
     * 
     * @var \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\CitationStylesheetRepository $citationStylesheetRepository;
     */
    protected $citationStylesheetRepository;

    /**
     * @return void 
     */
    protected function initializeAction() {

        $this->citationStylesheetRepository =& $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\CitationStylesheetRepository');
        
        $this->pageId = intval(GeneralUtility::_GP('id'));
    }

    /**
     * injectCitationStylesheetRepository
     *
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\CitationStylesheetRepository $citationStylesheetRepository
     * @return void
     */
    public function injectCitationStylesheetRepository(CitationStylesheetRepository $citationStylesheetRepository) {
        $this->citationStylesheetRepository = $citationStylesheetRepository;
    }

    /**
     * assigns all stylesheets in view
     * @return void 
     */
    public function listAction() {

        $result = $this->citationStylesheetRepository->findAllOfBEUser();
        $this->view->assign('styles', $result);
        $path = ExtensionManagementUtility::extPath('ext_bibsonomy_csl')."/Resources/Private/Posts/einstein.xml";
        $post = file_get_contents($path);
        $modelUnserializer = new XMLModelUnserializer($post);
        $post = $modelUnserializer->convertToModel();
        $this->view->assign('post', $post);
    }

    /**
     *
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet $stylesheet
     */
    public function newAction(CitationStylesheet $stylesheet = null) {

        $styleList = $this->citationStylesheetRepository->findAllStyles();
        $this->view->assign('styles', $styleList);
        $this->view->assign('stylesheet', $stylesheet);
    }

    /**
     * adds a new stylesheet to the repository
     * @param string $xmlSource 
     * @return void
     */
    public function createAction($xmlSource = '') {

        if ($this->request->hasArgument('xmlSource')) {
            $xmlSource = $this->request->getArgument('xmlSource');

            try {
                $stylesheet = Helper::createStylesheetObject($xmlSource, $this->pageId);
                try {
                    $this->citationStylesheetRepository->add($stylesheet);
                } catch(RepositoryException $e) {
                    $this->controllerContext->getFlashMessageQueue()->push($this->createFlashMessage(
                        $e->getMessage(),
                        'ERROR',
                        FlashMessage::ERROR
                    ));
                    return;
                }
                $this->controllerContext->getFlashMessageQueue()->push(
                    $this->createFlashMessage(
                        'New stylesheet "' . $stylesheet->getTitle() . '" has been saved.',
                        'Success',
                        FlashMessage::OK)
                );
            } catch (\Exception $e) {
                $exceptionDescription = 'Exception in '.$e->getFile(). ' on line '.$e->getLine();
                $this->controllerContext->getFlashMessageQueue()->push(
                    $this->createFlashMessage(
                        $e->getMessage()."<br />$exceptionDescription",
                        'Error',
                        FlashMessage::ERROR)
                );
            }
        }
    }

    /**
     * imports a new stylesheet from the given url and adds it to the repository
     *
     * @param string $stylePath
     *
     * @throws FileNotFoundException
     * @throws \AcademicPuma\ExtBibsonomyCsl\Domain\Exception\InvalidStylesheetException
     */
    public function importAction($stylePath = "") {

        if ($this->request->hasArgument('stylePath')) {

            $path = $this->request->getArgument('stylePath');

            if (!file_exists($path)) {
                throw new FileNotFoundException($path);
            }

            $xmlSource = file_get_contents($path);
            $stylesheet = Helper::createStylesheetObject($xmlSource, $this->pageId);
            try {
                $this->citationStylesheetRepository->add($stylesheet);
            } catch(RepositoryException $e) {
                $this->controllerContext->getFlashMessageQueue()->push($this->createFlashMessage(
                    $e->getMessage(),
                    'ERROR',
                    FlashMessage::ERROR
                ));
                return;
            }
            $this->controllerContext->getFlashMessageQueue()->push(
                $this->createFlashMessage(
                    'New stylesheet "' . $stylesheet->getTitle() . '" has been imported.',
                    'Success',
                    FlashMessage::OK)
            );
        }

    }

    /**
     * @todo implement when needed
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet $stylesheet
     * @return void
     */
    public function editAction(CitationStylesheet $stylesheet) {
        //TODO: implement
    }

    /**
     * @todo implement when needed
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet $stylesheet
     * @return void
     */
    public function updateAction(CitationStylesheet $stylesheet) {
        //TODO: implement
    }

    /**
     * deletes the given stylesheet
     *
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet $stylesheet
     *
     * @throws \TYPO3\CMS\Extbase\Mvc\Exception\UnsupportedRequestTypeException
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException
     */
    public function deleteAction(CitationStylesheet $stylesheet) {

        $this->citationStylesheetRepository->remove($stylesheet);
        $this->controllerContext->getFlashMessageQueue()->push('The stylesheet "' . $stylesheet->getTitle() . '" has been removed.');
        $this->redirect('list');
    }

    public function uploadAction() {

        if ($this->request->hasArgument('file')) {

            $file = $this->request->getArgument('file');

            if ($file) {

                /** @var \TYPO3\CMS\Core\Utility\File\BasicFileUtility $fileUtility */
                $fileUtility = $this->objectManager->get('\\TYPO3\\CMS\\Core\\Utility\\File\\BasicFileUtility');
                $fileName = $fileUtility->getUniqueName($file['name'], GeneralUtility::getFileAbsFileName('uploads/'),
                                                        1);

                GeneralUtility::upload_copy_move($file['tmp_name'], $fileName);
            } else {
                $this->controllerContext->getFlashMessageQueue()
                                        ->push($this->createFlashMessage('Upload has failed.', 'ERROR', FlashMessage::ERROR));

                return;
            }

            $xmlSource = Helper::getDataFromCSLFile($fileName);

            $stylesheet = Helper::createStylesheetObject($xmlSource, $this->pageId);
            try {
                $this->citationStylesheetRepository->add($stylesheet);
            } catch(RepositoryException $e) {
                $this->controllerContext->getFlashMessageQueue()->push($this->createFlashMessage(
                    $e->getMessage(),
                    'ERROR',
                    FlashMessage::ERROR
                ));
                return;
            }

            $this->controllerContext->getFlashMessageQueue()
                                    ->push($this->createFlashMessage('New stylesheet "' . $stylesheet->getTitle() . '" has been added.', 'Success', FlashMessage::OK));
            //$this->view->assign("stylesheet", $stylesheet);
        }
    }

    public function jsonAction() {
        $qry = filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING);
        $styles = $this->citationStylesheetRepository->findAllStylesJsonByQuery($qry);
        header('Content-Type: application/json');
        print json_encode($styles);
        die;
    }

    /**
     * A template method for displaying custom error flash messages, or to
     * display no flash message at all on errors. Override this to customize
     * the flash message in your action controller.
     *
     * @return string|boolean The flash message or FALSE if no flash message should be set
     */
    protected function getErrorFlashMessage() {
        return 'An error occurred while trying to call ' . get_class($this) . '->' . $this->actionMethodName . '()';
    }




}

