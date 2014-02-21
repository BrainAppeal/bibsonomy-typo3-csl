<?php

/* * *************************************************************
 *  Copyright notice
 *
 *  (c) 2012 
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

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/citeproc-php/CiteProc.php";
require_once t3lib_extMgm::extPath("fluid") . "Classes/Core/ViewHelper/TagBuilder.php";

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class Tx_ExtBibsonomyCsl_ViewHelpers_CslPublicationRendererViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {

    /**
     *
     * @param string $jsonSource
     * @param string $xmlSource
     * @param string $host
     * @return string 
     */
    public function render($jsonSource, $xmlSource) {

        $citeproc = citeproc::getInstance($xmlSource);

        $object = json_decode($jsonSource);
        
        if ($object == null) {
            throw new Tx_ExtBibsonomyCsl_Domain_Exception_JsonDecodeException();
        }

        $out = $citeproc->render($object);
        
        return $out;
    }

}

?>
