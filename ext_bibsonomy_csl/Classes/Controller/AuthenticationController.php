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

use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use AcademicPuma\OAuth\OAuthAdapter;

/**
 * AuthenticationController
 */
class AuthenticationController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController {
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
        global $_EXTKEY;
        $confArray = unserialize($GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl']);

        $consumerKey = $confArray['oauthConsumerToken'];
        $consumerSecret = $confArray['oauthConsumerSecret'];

        $baseUrl = $confArray['defaultHostSystemUrl'];

        $uriBuilder = $this->controllerContext->getUriBuilder();
        $callbackUrl = $uriBuilder->setNoCache(true)
                    ->setCreateAbsoluteUri(true)
                    ->setUseCacheHash(false)
                    ->uriFor('oauthcallback', [], $this->request->getControllerName(), $this->request->getControllerExtensionName(), $this->request->getPluginName());



        print_r($callbackUrl);
        echo "<br />";
        //3cea3b56756760c7adc50721192e050774c42cd9
        //$callbackUrl = preg_replace('/&moduleToken=[A-Za-z0-9]{40}/','',$callbackUrl);
        print_r($callbackUrl);

        die;
        $adapter = new OAuthAdapter([
            'consumerKey'       => $consumerKey,
            'consumerSecret'    => $consumerSecret,
            'callbackUrl'       => $callbackUrl,
            'baseUrl'           => $baseUrl."/"
        ]);

        try {
            $requestToken = $adapter->getRequestToken(); //get Request Token
            $_SESSION['REQUEST_TOKEN'] = serialize($requestToken); //save Request Token in the session

        } catch(\Exception $e) {
            print_r($requestToken);
            print_r($e);
            return;
        }

        $adapter->redirect($requestToken);

    }

    public function oauthcallbackAction() {
        print_r($this->request->getArguments());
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
		$this->addFlashMessage('The object was created. Please be aware that this action is publicly accessible unless you implement an access check. See <a href="http://wiki.typo3.org/T3Doc/Extension_Builder/Using_the_Extension_Builder#1._Model_the_domain" target="_blank">Wiki</a>', '', \TYPO3\CMS\Core\Messaging\AbstractMessage::ERROR);
		$this->authenticationRepository->add($newAuthentication);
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
		$this->addFlashMessage('The object was updated. Please be aware that this action is publicly accessible unless you implement an access check. See <a href="http://wiki.typo3.org/T3Doc/Extension_Builder/Using_the_Extension_Builder#1._Model_the_domain" target="_blank">Wiki</a>', '', \TYPO3\CMS\Core\Messaging\AbstractMessage::ERROR);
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
		$this->addFlashMessage('The object was deleted. Please be aware that this action is publicly accessible unless you implement an access check. See <a href="http://wiki.typo3.org/T3Doc/Extension_Builder/Using_the_Extension_Builder#1._Model_the_domain" target="_blank">Wiki</a>', '', \TYPO3\CMS\Core\Messaging\AbstractMessage::ERROR);
		$this->authenticationRepository->remove($authentication);
		$this->redirect('list');
	}

}