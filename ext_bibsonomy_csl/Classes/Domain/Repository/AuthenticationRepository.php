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

use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthExistException;
use AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication;
use TYPO3\CMS\Core\FormProtection\Exception;
use TYPO3\CMS\Extbase\Persistence\Generic\Exception\RepositoryException;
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

	/**
	 * @param Authentication $authentication
	 *
	 * @throws AuthExistException
	 */
    public function add($authentication) {


        if ($this->uniqueExist($authentication)) {
	        throw new AuthExistException(
		        'Operation not allowed! You have an user access already saved for "'.$authentication->getHostUserName().'" on "'.$authentication->getHostAddress().'".',
		        20150906,
		        null,
		        $authentication->getHostUserName(),
		        $authentication->getHostAddress(),
		        $authentication->getEnableOAuth()
	        );
        }

        $record = array(
            'pid' => 0,
            'host_address' => $authentication->getHostAddress(),
            'host_user_name' => $authentication->getHostUserName(),
            'host_api_key' => $authentication->getHostApiKey(),
            'serialized_access_token' => $authentication->getSerializedAccessToken(),
            'tstamp' => mktime(),
            'crdate' => mktime(),
            'cruser_id' => $GLOBALS["BE_USER"]->user["uid"]
        );

        if (!$GLOBALS['TYPO3_DB']->exec_INSERTquery('tx_extbibsonomycsl_domain_model_authentication', $record)) {
	        throw new RepositoryException('could not create data set.');
        }

    }

	public function findAllBasicAuthOfUser($cruserId) {
		$query = $this->createQuery();
		$query->getQuerySettings()->setRespectStoragePage(false);
		$_query = $query->matching($query->logicalAnd(
				$query->equals("cruser_id", $cruserId),
	            $query->equals("enable_o_auth", 0)
			));
		return $_query->execute();

	}

	/**
	 * @param Authentication $authentication
	 *
	 * @return int
	 */
	private function uniqueExist(Authentication $authentication) {
		$query = $this->createQuery();
		$conditions = [
			$query->equals('cruser_id', $GLOBALS["BE_USER"]->user["uid"]),
		    $query->equals('enable_o_auth', $authentication->getEnableOAuth()),
		    $query->equals('host_address', $authentication->getHostAddress()),
		    $query->equals('host_user_name', $authentication->getHostUserName())
		];
		return $query->matching($query->logicalAnd($conditions))->execute()->count();
	}

	public function findAllOAuthOfUser( $cruserId ) {
		$query = $this->createQuery();
		$query->getQuerySettings()->setRespectStoragePage(false);
		$_query = $query->matching($query->logicalAnd(
			$query->equals("cruser_id", $cruserId),
			$query->equals("enable_o_auth", 1)
		));
		return $_query->execute();
	}
}