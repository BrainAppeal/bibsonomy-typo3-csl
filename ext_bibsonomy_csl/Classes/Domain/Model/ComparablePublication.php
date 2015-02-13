<?php

/*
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

namespace AcademicPuma\ExtBibsonomyCsl\Domain\Model;

/**
 * Defines functions for comparing a <code>Publication</code> object by year,
 * title, author and type
 * 
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
interface ComparablePublication {
    
    /**
     * compares year for php sorting function
     * 
     * @param ComparablePublication $b
     * @return integer
     */
    public function cmpYear(ComparablePublication $b);
    
    /**
     * compares title for php sorting function
     * 
     * @param ComparablePublication $b
     * @return integer
     */
    public function cmpTitle(ComparablePublication $b);
    
    
    /**
     * compares author for php sorting function
     * 
     * @param ComparablePublication $b
     * @return integer
     */
    public function cmpAuthor(ComparablePublication $b);
    
    /**
     * compares publication type for php sorting function
     *
     * @param ComparablePublication $b 
     * @param mixed $typeOrder
     * @return integer
     */
    public function cmpType(ComparablePublication $b, $typeOrder);
}
