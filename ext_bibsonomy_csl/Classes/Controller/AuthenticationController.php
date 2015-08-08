<?php
/*
 * citeproc-php is a citation and bibliography formatter based on 
 * the Citation Style Language (CSL).
 *
 * Copyright (C) 2015 Sebastian Böttger
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace AcademicPuma\ExtBibsonomyCsl\Controller;

use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException;
use AcademicPuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository;
use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use TYPO3\CMS\Core\Messaging\FlashMessage;

/**
 * Short description
 *
 * @since 07.08.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
class AuthenticationController extends DefaultActionController {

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
     */
    public function injectPublicationRepository(\AcademicPuma\ExtBibsonomyCsl\Domain\Repository\AuthenticationRepository $authenticationRepository) {

        $this->authenticationRepository = $authenticationRepository;
    }

    /**
     *
     */
    public function initializeAction() {
        if ($this->authenticationRepository == null) {

            $this->authenticationRepository = $this->objectManager->get('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\AuthenticationRepository');
        }
    }

    public function showAction() {
        if ($this->request->hasArgument('hostUserName') || $this->request->hasArgument('hostApiKey')) {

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
        }

        $userId = $GLOBALS["BE_USER"]->user["uid"];
        $auth = $this->authenticationRepository->findByCruserId($userId);

        if (empty($auth)) {
            $auth = Helper::createAuthenticationObject("", "");
        }

        $this->view->assign('auth', $auth);
    }
}