<?php
namespace AcademicPuma\ExtBibsonomyCsl\ViewHelpers;

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;
use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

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
	 *
	 * @return string
	 */
    public function render($type) {

        return '<img style="z-index: 1;" src="'.  ExtensionManagementUtility::extRelPath('ext_bibsonomy_csl').'Resources/Public/Images/entrytypes/'.$type.'.jpg" />';
    }

}
