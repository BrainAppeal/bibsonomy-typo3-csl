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

use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException;
use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthExistException;
use Academicpuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository;
use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use AcademicPuma\ExtBibsonomyCsl\Lib\Storage\BackendSessionStorage;
use AcademicPuma\OAuth\OAuthAdapter;
use TYPO3\CMS\Fluid\Core\Rendering\RenderingContext;
use TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper;

/**
 * AuthenticationController
 */
class OAuthController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController {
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
		$result = $this->authenticationRepository->findAllOAuthOfUser($cruserId);


		$this->view->assign('auths', $result);
	}

	/**
	 * action show
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication
	 * @return void
	 */
	public function showAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication = null) {
		if (empty($authentication) && $this->request->hasArgument('hostUserName') || $this->request->hasArgument('hostApiKey')) {

		            $hostUserName = $this->request->getArgument('hostUserName');
		            $hostApiKey = $this->request->getArgument('hostApiKey');
		            if (empty($hostUserName) || empty($hostApiKey)) {
		                $this->controllerContext->getFlashMessageQueue()->push($this->createFlashMessage(
		                    'User Name and API Key must be set.',
		                    'ERROR',
		                    FlashMessage::ERROR
		                ));
		                return;
		            }
		            try {
		                $authObject = Helper::createAuthenticationObject($hostUserName, $hostApiKey);

		                $this->authenticationRepository->add($authObject);
		            } catch(\TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException $e) {
		                $this->controllerContext->getFlashMessageQueue()->push($this->createFlashMessage(
		                    'Not saved.',
		                    'ERROR',
		                    FlashMessage::ERROR
		                ));
		            }
		} else if(!empty($authentication)) {
			$auth = $authentication;
		}
			
		        $userId = $GLOBALS["BE_USER"]->user["uid"];
		        $auth = $this->authenticationRepository->findByCruserId($userId);

		        if (empty($auth)) {
		            $auth = Helper::createAuthenticationObject("", "");
		        }

		        $this->view->assign('auth', $auth);
		//$this->view->assign('authentication', $authentication);
	}

    public function oauthAction() {

        $adapter = $this->prepareOAuthAdapter();

        try {
            $requestToken = $adapter->getRequestToken(); //get Request Token

	        /** @var BackendSessionStorage  $sessionStorage */
	        $sessionStorage = $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Lib\\Storage\\BackendSessionStorage');

	        $sessionStorage->storeObject($requestToken, 'REQUEST_TOKEN');

        } catch(\Exception $e) {
            print_r($requestToken);
            print_r($e);
            return;
        }

        $adapter->redirect($requestToken);

    }

    public function callbackAction() {
	    $defaultHostSystemUrl = unserialize($GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl'])['defaultHostSystemUrl'];


	    /** @var BackendSessionStorage  $sessionStorage */
	    $sessionStorage = $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Lib\\Storage\\BackendSessionStorage');
		$requestToken = $sessionStorage->getObject('REQUEST_TOKEN');

	    $adapter = $this->prepareOAuthAdapter();

	    $accessToken = $adapter->getAccessToken($requestToken); //fetch Access Token

	    $newAuthentication = new \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication();

		$newAuthentication->setSerializedAccessToken(serialize($accessToken));
	    $newAuthentication->getEnableOAuth(1);
	    $newAuthentication->setCreateDate(new \DateTime('now'));

	    $newAuthentication->setHostAddress($defaultHostSystemUrl);
	    $newAuthentication->setHostUserName(filter_input(INPUT_GET, 'user_id', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
		$newAuthentication->setPid(0);
	    try {
		    $this->authenticationRepository->add( $newAuthentication );
	    } catch (AuthExistException $e) {
		    //$this->
	    }
	    $this->addFlashMessage('Added successfully');
	    $this->redirect('list');
    }

	/**
	 * action new
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication
	 * @ignorevalidation $newAuthentication
	 * @return void
	 */
	public function newAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication = NULL) {

		$this->view->assign('newAuthentication', $newAuthentication);
	}

	/**
	 * action create
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication
	 * @return void
	 */
	public function createAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $newAuthentication) {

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
	 * action edit
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication
	 * @ignorevalidation $authentication
	 * @return void
	 */
	public function editAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication) {
		$this->view->assign('authentication', $authentication);
	}

	/**
	 * action update
	 *
	 * @param \AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication
	 * @return void
	 */
	public function updateAction(\AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication $authentication) {
		$this->authenticationRepository->update($authentication);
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

	private function prepareOAuthAdapter() {

		$confArray      = unserialize( $GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl'] );
		$consumerKey    = $confArray['oauthConsumerToken'];
		$consumerSecret = $confArray['oauthConsumerSecret'];
		$baseUrl        = $confArray['defaultHostSystemUrl'];
		$uriBuilder     = $this->controllerContext->getUriBuilder();
		$callbackUrl    = $uriBuilder->setNoCache(true)
		                             ->setCreateAbsoluteUri(true)
		                             ->setUseCacheHash(false)
		                             ->uriFor('callback', [], $this->request->getControllerName(),
		                                       $this->request->getControllerExtensionName(),
		                                       $this->request->getPluginName());
		$adapter        = new OAuthAdapter([
            'consumerKey'    => $consumerKey,
            'consumerSecret' => $consumerSecret,
            'callbackUrl'    => $callbackUrl,
            'baseUrl'        => $baseUrl . "/"
        ]);

		return $adapter;
	}

}