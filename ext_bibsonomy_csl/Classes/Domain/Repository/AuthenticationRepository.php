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

namespace Academicpuma\ExtBibsonomyCsl\Domain\Repository;

use AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication;
use \TYPO3\CMS\Extbase\Persistence\Repository;
/**
 * Short description
 *
 * @since 07.08.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
class AuthenticationRepository extends Repository{

    public function findByHostUserName($hostUserName) {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);

        return $query->matching($query->equals("id", $hostUserName))->execute()->getFirst();
    }

    public function findByCruserId($cruserId) {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        return $query->matching($query->equals("cruser_id", $cruserId))->execute()->getFirst();
    }

    public function add($authentication) {
        $userId = $GLOBALS["BE_USER"]->user["uid"];
        $query = $this->createQuery();

        if ($query->matching($query->equals('cruser_id', $userId))->count() > 0) {

        }

        $record = array(
            'pid' => 0,
            'host_user_name' => $authentication->getHostUserName(),
            'host_api_key' => $authentication->getHostApiKey(),
            'serialized_access_token' => $authentication->getSerializedAccessToken(),
            'tstamp' => mktime(),
            'crdate' => mktime(),
            'cruser_id' => $userId,
        );

        $res = $GLOBALS['TYPO3_DB']->exec_INSERTquery('tx_extbibsonomycsl_domain_model_authentication', $record);
    }
}