<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

namespace Academicpuma\ExtBibsonomyCsl\ViewHelpers;

use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper as AbstractViewHelper;
use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility as ExtensionManagementUtility;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class CslThumbnailRendererDummyViewHelper extends AbstractViewHelper {

    /**
     * 
     * @param string $type
     */
    public function render($type) {

        return '<img style="z-index: 1;" src="'.  ExtensionManagementUtility::extRelPath('ext_bibsonomy_csl').'Resources/Public/Images/'.$type.'.jpg" />';
    }

}
