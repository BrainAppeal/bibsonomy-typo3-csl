<?php

/**
 *  PUMA/BibSonomy CSL (ext_bibsonomy_csl) is a TYPO3 extension which
 *  enables users to render publication lists from PUMA or BibSonomy in
 *  various styles.
 *
 *  Copyright notice
 * (c) 2022 Kevin Choong <choong.kvn@gmail.com>
 *          Sebastian Böttger <boettger@cs.uni-kassel.de>
 *
 *  HothoData GmbH (http://www.academic-puma.de)
 *  Knowledge and Data Engineering Group (University of Kassel)
 *
 *  All rights reserved
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace AcademicPuma\ExtBibsonomyCsl\Controller;

use AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication;
use AcademicPuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository;
use AcademicPuma\ExtBibsonomyCsl\Utils\BackendUtils;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Mvc\Exception\StopActionException;
use TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException;
use TYPO3\CMS\Extbase\Persistence\Exception\UnknownObjectException;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

/**
 * AuthenticationController
 */
class AuthenticationController extends ActionController
{

    /**
     * authenticationRepository
     *
     * @var AuthenticationRepository
     */
    protected $authenticationRepository = null;

    public function __construct(AuthenticationRepository $authenticationRepository)
    {
        $this->authenticationRepository = $authenticationRepository;
    }

    /**
     * action list
     *
     * @return string
     */
    public function listAction(): ResponseInterface
    {
        global $GLOBALS;
        $userId = $GLOBALS["BE_USER"]->user["uid"];

        $authentications = $this->authenticationRepository->findByCruserId($userId);
        $this->view->assign('authentications', $authentications);

        return $this->htmlResponse($this->view->render());
    }

    /**
     * action new
     *
     * @return string
     */
    public function newAction(): ResponseInterface
    {
        $hosts = [];
        $config = [];
        foreach (BackendUtils::getHosts($config)['items'] as $host) {
            $hosts[] = [
                "key" => $host[1],
                "value" => $host[0],
            ];
        }
        $this->view->assign('hosts', $hosts);

        return $this->htmlResponse($this->view->render());
    }

    /**
     * action create
     *
     * @param Authentication $newAuthentication
     * @throws StopActionException
     * @throws IllegalObjectTypeException
     */
    public function createAction(Authentication $newAuthentication): void
    {
        global $GLOBALS;
        $userId = $GLOBALS["BE_USER"]->user["uid"];
        $newAuthentication->setCruserId($userId);

        $message = LocalizationUtility::translate(
            "LLL:EXT:ext_bibsonomy_csl/Resources/Private/Language/locallang_db.xlf:module.authentication.new.success",
            'ExtBibsonomyCsl'
        );
        $this->addFlashMessage($message, "", ContextualFeedbackSeverity::OK);
        $this->authenticationRepository->add($newAuthentication);
        $this->redirect('list');
    }

    /**
     * action edit
     *
     * @param Authentication $authentication
     * @return string
     */
    #[\TYPO3\CMS\Extbase\Annotation\IgnoreValidation(['value' => 'authentication'])]
    public function editAction(Authentication $authentication): ResponseInterface
    {
        $hosts = [];
        $config = [];
        foreach (BackendUtils::getHosts($config)['items'] as $host) {
            $hosts[] = [
                "key" => $host[1],
                "value" => $host[0],
            ];
        }
        $this->view->assign('hosts', $hosts);
        $this->view->assign('authentication', $authentication);

        return $this->htmlResponse($this->view->render());
    }

    /**
     * action update
     *
     * @param Authentication $authentication
     * @throws IllegalObjectTypeException
     * @throws StopActionException
     * @throws UnknownObjectException
     */
    public function updateAction(Authentication $authentication): ResponseInterface
    {
        // $this->addFlashMessage('The object was updated. Please be aware that this action is publicly accessible unless you implement an access check. See https://docs.typo3.org/p/friendsoftypo3/extension-builder/master/en-us/User/Index.html', '', ContextualFeedbackSeverity::WARNING);
        $this->authenticationRepository->update($authentication);
        return $this->redirect('list');
    }

    /**
     * action delete
     *
     * @param Authentication $authentication
     * @throws IllegalObjectTypeException
     * @throws StopActionException
     */
    public function deleteAction(Authentication $authentication): ResponseInterface
    {
        // $this->addFlashMessage('The object was deleted. Please be aware that this action is publicly accessible unless you implement an access check. See https://docs.typo3.org/p/friendsoftypo3/extension-builder/master/en-us/User/Index.html', '', ContextualFeedbackSeverity::WARNING);
        $this->authenticationRepository->remove($authentication);
        return $this->redirect('list');
    }

    /**
     * action oauth
     *
     * @param Authentication $authentication
     * @throws IllegalObjectTypeException
     * @throws StopActionException
     */
    public function oauthAction(Authentication $authentication): ResponseInterface
    {
        return $this->redirect('list');
    }
}
