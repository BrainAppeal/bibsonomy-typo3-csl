<?php

/*
 * Copyright (C) 2014 Sebastian Böttger <boettger@cs.uni-kassel.de>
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

namespace Academicpuma\ExtBibsonomyCsl\Lib;

/**
 * 08.03.2014 
 * 
 * Description of Tx_ExtBibsonomyCsl_PublicationTypeUtils:
 * 
 * - Mapping for Entrytype (BibTeX) <=> Type (CSL)
 * - Default order for csl types
 * 
 * @package ext_bibsonomy_csl
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de> 
 */
class PublicationTypeUtils {
    
    /**
     * disable constructor
     */
    private function __construct() {}
    
    public static $defaultTypeOrder = array(
        'book',
        'article',
        'article-journal',
        'article-newspaper',
        'article-magazine',
        'paper-conference',
        'thesis',
        'chapter',
        'entry',
        'report',
        'patent',
        'legislation',
        'manuscript',
        'webpage'
    );
    
    private static $typeMap = array(
        'book'              => 'Book',
        'article'           => 'Article',
        'article-journal'   => 'Article in journal',
        'article-newspaper' => 'Article in newspaper',
        'article-magazine'  => 'Article in magazine',
        'paper-conference'  => 'Proceeding',
        'thesis'            => 'Thesis',
        'chapter'           => 'Chapter',
        'entry'             => 'Entry',
        'report'            => 'Report',
        'patent'            => 'Patent',
        'legislation'       => 'Legislation',
        'manuscript'        => 'Manuscript',
        'webpage'           => 'Webpage'
    );
    
    public static function getTypeTitle($type) {
        return self::$typeMap[$type];
    }
}
