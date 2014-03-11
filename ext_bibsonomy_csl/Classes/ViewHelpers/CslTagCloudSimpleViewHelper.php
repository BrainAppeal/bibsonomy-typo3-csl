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


/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class Tx_ExtBibsonomyCsl_ViewHelpers_CslTagCloudSimpleViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {

    /**
     * 
     * @param integer $maxcount
     * @param array<Tx_ExtBibsonomyCsl_Domain_Model_Tag> $tags
     * return string
     */
    public function render($maxcount, array $tags) {

        $max = 2;
        $min = 0.7;
        $ret = '';

        foreach ($tags as $tag) {
            $count = $tag->getUsercount();
            $size = ($count / $maxcount) * ($max - $min) + $min;
            $ret .= '<span style="font-size:' . sprintf("%01.2f", $size) . 'em;"><a href="' . $tag->getUrl() . '" target="_blank">' . $tag->getName() . '</a></span>' . "\n";
        }

        return $ret;
    }

}

?>
