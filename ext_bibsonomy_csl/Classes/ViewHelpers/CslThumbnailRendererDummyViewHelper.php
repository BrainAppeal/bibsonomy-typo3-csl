<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/Helper.php";

/**
 * Description of CslPublicationThumbnailRendererViewHelper
 *
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class Tx_ExtBibsonomyCsl_ViewHelpers_CslThumbnailRendererDummyViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {

    /**
     * 
     * @param string $type
     */
    public function render($type) {

        return '<img src="'.t3lib_extMgm::extRelPath('ext_bibsonomy_csl').'Resources/Public/Images/'.$type.'.jpg" />';
    }

}
