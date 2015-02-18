<?php
namespace Academicpuma\ExtBibsonomyCsl\Lib;

/*
 * Copyright (C) 2015 sebastian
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

use \Academicpuma\ExtBibsonomyCsl\Domain\Model\ComparablePublication as ComparablePublication;
use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\InvalidSortingTypeException as InvalidSortingTypeException;
/**
 * Description of PublicationSorter
 *
 * @author sebastian
 */
class PublicationComparator {
    
    const ORDER_ASC = 0;
    
    const ORDER_DESC = 1;
    
    /**
     *
     * @var string sorting value 
     */
    protected $sortingValue;
    
    /**
     *
     * @var string order 
     */
    protected $sortingOrder;

    /**
     *
     * @var array type order array 
     */
    protected $userDefinedTypeOrder;
    /**
     * 
     * @param string $sortingValue
     * @param integer $sortingOrder
     */
    public function __construct($sortingValue, $sortingOrder = self::ORDER_ASC, $userDefinedTypeOrder = null) {
        $this->sortingValue = $sortingValue;
        $this->sortingOrder = $sortingOrder;
        $this->userDefinedTypeOrder = $userDefinedTypeOrder;
    }
    
    /**
     * compare function for php sorting function
     *
     * @param \Academicpuma\ExtBibsonomyCsl\Domain\Model\ComparablePublication $a
     * @param \Academicpuma\ExtBibsonomyCsl\Domain\Model\ComparablePublication $b
     * @return int 
     */
    public function cmp(ComparablePublication $a, ComparablePublication $b) {

        if (empty($this->sortingValue)) {
            return 0;
        }
        
        if ($this->sortingValue === "year") {
            return ($this->sortingOrder === self::ORDER_ASC) ? $a->cmpYear($b) : (-1) * $a->cmpYear($b);
            
        //author
        } elseif ($this->sortingValue === "author") {
            return ($this->sortingOrder === self::ORDER_ASC) ? $a->cmpAuthor($b) : (-1) * $a->cmpAuthor($b);
            
        //title
        } elseif ($this->sortingValue === "title") {
            return ($this->sortingOrder === self::ORDER_ASC) ? $a->cmpTitle($b) : (-1) * $a->cmpTitle($b);
        
        //else type
        } else {
            if(is_null($this->userDefinedTypeOrder)) {
                throw new InvalidSortingTypeException('Sorting type is not set.');
            }
            return $a->cmpType($b, $this->userDefinedTypeOrder);
        }
    }  
}
