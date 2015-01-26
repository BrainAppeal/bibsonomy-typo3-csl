<?php

/* * *************************************************************
 *  Copyright notice
 *
 *  (c) 2014 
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
 * ************************************************************* */

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/PublicationTypeUtils.php";

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class Tx_ExtBibsonomyCsl_ViewHelpers_CslGroupingViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {

    protected $groupingValue = "";

    /**
     * 
     * @param string $groupingType
     * @param Tx_ExtBibsonomyCsl_Domain_Model_Publication $publication 
     * @param string $listHash
     * @param boolean $toTopLinks true if to-top-links should be rendered.
     * @return string
     */
    public function render($groupingType, $publication, $listHash, $toTopLinks) {

        if ($groupingType === 'none') {
            return '';
        }
        
        $ret = '';

        $grouping = (strpos($groupingType, 'year') !== false) ? 'year' : $groupingType;
        $groupingValue = (strpos($groupingType, 'year') !== false) ? $publication->getYear() : $publication->getType();
        
        if ($groupingValue !== $this->groupingValue) { //new group?
            
            $this->groupingValue = $groupingValue;
            $anchor = Tx_ExtBibsonomyCsl_Helper::replaceSpecialCharacters($groupingValue);
            $ret = '</ul>';
            $ret .= '<p class="tx-extbibsonomy-csl-group">';
            switch ($grouping) {
                case 'type':
                    $ret .= Tx_ExtBibsonomyCsl_PublicationTypeUtils::getTypeTitle($groupingValue);
                    break;
                case 'year':
                default:
                    $ret .= $groupingValue;
            }
            
            if($toTopLinks) {
                $uriBuilder = $this->controllerContext->getUriBuilder();
                $uriBuilder->reset();
                $uri = $uriBuilder->uriFor();
                $ret .= ' <small style="font-weight:normal;">[<a id="jmp_' . $anchor . '" href="'.$uri.'#tx-extbibsonomycsl-list-'.$listHash.'">to top</a>]</small>';
            }
            
            $ret .= '</p>';
            $ret .= '<ul>';
        }

        return $ret;
    }

}
