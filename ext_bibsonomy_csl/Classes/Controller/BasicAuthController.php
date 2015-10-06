<?php

/***************************************************************
 *
 *  Copyright notice
 *
 *  (c) 2015 Sebastian Böttger <boettger@cs.uni-kassel.de>, HothoData GmbH (http://www.academic-puma.de)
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
 ***************************************************************/

namespace AcademicPuma\ExtBibsonomyCsl\Controller;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl').'vendor/autoload.php';

use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthExistException;
use Academicpuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository;
use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use TYPO3\CMS\Fluid\Core\Rendering\RenderingContext;
use TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper;

/**
 * AuthenticationController
 */
class BasicAuthController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController {
    /**
     * authenticationRepository
     *
     * @var AuthenticationRepository
     */
    protected $authenticationRepository;

    /**
     * injectPublicationRepository
     *
     * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository $authenticationRepository
     * @return void
     *
    public function injectPublicationRepository(\AcademicPuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository $authenticationRepository) {

        $this->authenticationRepository = $authenticationRepository;
    }
	*/
    /**
     *
     */
    public function initializeAction() {
        if ($this->authenticationRepository == null) {

            $this->authenticationRepository = $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\AuthenticationRepository');
        }
    }

	public function listAction() {
		$cruserId = $GLOBALS["BE_USER"]->user["uid"];
		$result = $this->authenticationRepository->findAllBasicAuthOfUser($cruserId);


		$this->view->assign('auths', $result);
	}


	/**
	 * action new
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication
	 * @ignorevalidation $newAuthentication
	 * @return void
	 */
	public function newAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication = NULL) {
		$helper = new Helper();

		$this->view->assign('newAuthentication', $newAuthentication);
		$this->view->assign('hosts', $helper->getHosts());
	}

	/**
	 * action create
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication
	 * @return void
	 */
	public function createAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication) {
		$newAuthentication->setCreateDate(new \DateTime('now'));

		try {
			$this->authenticationRepository->add($newAuthentication);
		} catch(AuthExistException $e) {
			$translation = new TranslateViewHelper();
			/** @var RenderingContext $renderingContext */
			$renderingContext = $this->objectManager->get('TYPO3\\CMS\\Fluid\\Core\\Rendering\\RenderingContext');
			$renderingContext->setControllerContext($this->controllerContext);

			$translation->setRenderingContext($renderingContext);
			$translation->setArguments([
               'key' => 'be.authentication.exist',
               0 => $e->getHostUserName(),
               1 => $e->getHostAddress()
			]);
			$this->addFlashMessage($translation->render(), \TYPO3\CMS\Core\Messaging\AbstractMessage::ERROR);
			$this->redirect('list');
			return;
		}
		$this->addFlashMessage('Added successfully');
		$this->redirect('list');
	}

	/**
	 * action delete
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication
	 * @return void
	 */
	public function deleteAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication) {
		$this->authenticationRepository->remove($authentication);
		$this->redirect('list');
	}

}