<?php
namespace Academicpuma\ExtBibsonomyCsl\Controller;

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


use \TYPO3\CMS\Core\Utility\GeneralUtility as GeneralUtility;

use \Academicpuma\ExtBibsonomyCsl\Domain\Repository\DocumentRepository as DocumentRepository;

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
class DocumentController extends DefaultActionController {

    /**
     * publicationRepository
     *
     * @var \Academicpuma\ExtBibsonomyCsl\Domain\Repository\DocumentRepository
     */
    protected $documentRepository;

    /**
     * injectDocumentRepository
     *
     * @param \Academicpuma\ExtBibsonomyCsl\Domain\Repository\DocumentRepository $documentRepository
     * @return void
     */
    public function injectDocumentRepository(DocumentRepository $documentRepository) {

        $this->documentRepository = $documentRepository;
    }

    /**
     * @return void 
     */
    public function initializeAction() {
        if ($this->documentRepository == null) {
            $this->documentRepository = $this->objectManager->get('\\Academicpuma\\ExtBibsonomyCsl\\Domain\\Repository\\DocumentRepository');
        }
    }

    /**
     * 
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     * @param string $preview
     */
    public function previewAction($intraHash, $fileName, $userName, $preview) {
        $this->documentRepository->getImage($this->settings, $userName, $intraHash, $fileName, $preview);
    }
    
    /**
     * 
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     */
    public function downloadAction($intraHash, $fileName, $userName) {
        $this->documentRepository->getDownload($this->settings, $userName, $intraHash, $fileName);
    }

}
