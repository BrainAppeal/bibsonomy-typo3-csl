<?php

declare(strict_types=1);

namespace AcademicPuma\ExtBibsonomyCsl\Domain\Repository;


use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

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

/**
 * The repository for CitationStylesheets
 */
class CitationStylesheetRepository extends Repository
{
    /**
     * Returns all objects of this repository for the given cruser id.
     *
     * @return QueryResultInterface|array
     */
    public function findByCruserId(int $cruserId)
    {
        $query = $this->createQuery();
        $query->matching($query->equals('cruser_id', $cruserId));
        return $query->execute();
    }

    /**
     * Returns all objects of this repository for the given id.
     *
     * @return object
     */
    public function findById($id)
    {
        $query = $this->createQuery();
        $query->matching($query->equals('id', $id));
        return $query->execute()->getFirst();
    }
}
