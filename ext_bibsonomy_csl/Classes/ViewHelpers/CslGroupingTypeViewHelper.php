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
class Tx_ExtBibsonomyCsl_ViewHelpers_CslGroupingTypeViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {

    protected $oldType = "";

    /**
     * render
     * 
     * @param string $year
     * @return string 
     */
    public function render($type) {

        $ret = '';

        if ($type !== $this->oldType) {
            
            $this->oldType = $type;
            $anchor = Tx_ExtBibsonomyCsl_Helper::replaceSpecialCharacters($type);
            $ret = '</ul>';
            $ret .= '<p class="tx-extbibsonomy-csl-group"><a id="jmp_' . $anchor . '"></a>' . Tx_ExtBibsonomyCsl_PublicationTypeUtils::getTypeTitle($type) . '</p>';
            $ret .= '<ul>';
        }

        return $ret;
    }

}
