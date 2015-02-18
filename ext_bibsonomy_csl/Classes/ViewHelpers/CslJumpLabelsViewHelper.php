<?php
namespace Academicpuma\ExtBibsonomyCsl\ViewHelpers;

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


use \Academicpuma\ExtBibsonomyCsl\Lib\Helper as Helper;
use \Academicpuma\ExtBibsonomyCsl\Lib\PublicationTypeUtils as PublicationTypeUtils;

use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper as AbstractViewHelper;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class CslJumpLabelsViewHelper extends AbstractViewHelper {

    /**
     *
     * 
     * @param array $publications
     * @param string $groupType
     * @param string $listHash list hash of publication list
     * @return string
     */
    public function render($publications, $groupType, $listHash) {

        $oldGroup = '';
        $ret = '';
        if (count($publications) > 0) {
            $ret = '<p id="tx-extbibsonomycsl-list-'.$listHash.'">';
            
            $uriBuilder = $this->controllerContext->getUriBuilder();
            
            $uri = $uriBuilder->uriFor();
            
            foreach ($publications as $group => $list) {
                if ($group != $oldGroup) {
                    $oldGroup = $group;
                    $anchor = Helper::replaceSpecialCharacters($group);
                    $groupName = ($groupType !== 'type') ? $group : PublicationTypeUtils::getTypeTitle($group);
                    $ret .= '[<a href="'.$uri.'#jmp_' . $anchor . '">' . $groupName . '</a>] ';
                }
            }
            $ret .= '</p>';
        }
        return $ret;
    }
}
