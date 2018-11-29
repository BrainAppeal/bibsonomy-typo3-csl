<?php

/*
 *  PUMA/BibSonomy CSL (ext_bibsonomy_csl) is a TYPO3 extension which
 *  enables users to render publication lists from PUMA or BibSonomy in
 *  various styles.
 *
 *  Copyright notice
 *  (c) 2015 Sebastian Böttger <seboettg@gmail.com>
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


/**
 * Download Controller for frontend plugin 'Bibsonomy Publication List'.
 * Contains an action to generate a pdf-preview
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Kevin Choong <kch@cs.uni-kassel.de>
 *
 */
class RealURLController
{

    public function initializeAction()
    {

        if ($this->authenticationRepository == null) {

            $this->authenticationRepository = $this->objectManager->get('AcademicPuma\\ExtBibsonomyCsl\\Domain\\Repository\\AuthenticationRepository');
        }
    }
    public function listAction()
    {

        $cruserId = $GLOBALS["BE_USER"]->user["uid"];
        $results  = $this->authenticationRepository->findAllOAuthOfUser($cruserId);
        $arr      = [];
        $now      = new \DateTime('now');

        foreach ($results as $result) {
            $date = $result->getCreateDate();
            $date->setTimezone(new \DateTimeZone(date_default_timezone_get()));

            $arr[] = 365 - intval($now->diff($result->getCreateDate())->days);
        }

        $confArray = unserialize($GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl']);
        $this->view->assign('dateDiffs', $arr);
        $this->view->assign('auths', $results);
        $this->view->assign('hostSystem', $confArray['defaultHostSystemUrl']);
        $this->view->assign('iconsAvailable', $GLOBALS['TBE_STYLES']['spriteIconApi']['iconsAvailable']);
    }
}