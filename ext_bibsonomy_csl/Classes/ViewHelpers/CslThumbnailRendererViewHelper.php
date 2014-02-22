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
class Tx_ExtBibsonomyCsl_ViewHelpers_CslThumbnailRendererViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {

    /**
     * 
     * @param string $pubHash
     * @param array $documents
     * @param string $preview
     * @param string $width;
     */
    public function render($pubHash, array $documents = array(), $preview = "SMALL", $width = "57") {

        $userName = $documents[0]->userName;
        $fileName = $documents[0]->fileName;

        $action = "preview";
        $arguments = array("intraHash" => $pubHash, "fileName" => $fileName, "userName" => $userName, "preview" => $preview);
        $controller = "Document";
        $extensionName = "extbibsonomycsl";
        $pluginName = "publicationlist";

        $uriBuilder = $this->controllerContext->getUriBuilder();
        $src = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);
        
        $arguments['preview'] = "LARGE";
        $large = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);

        
        $img = new Tx_Fluid_Core_ViewHelper_TagBuilder('img');
        $img->addAttribute('src', $src);
        $img->addAttribute('alt', $fileName);
        $img->addAttribute('style', 'width: '.$width.'px;');
        $img->addAttribute("onmouseover", "showtrail('".$large."');"); 
        $img->addAttribute("onmouseout","hidetrail();");
        $img->forceClosingTag(TRUE);

        unset($arguments['preview']);
        $href = $uriBuilder->uriFor("download", $arguments, $controller, $extensionName, $pluginName);
        
        $a = new Tx_Fluid_Core_ViewHelper_TagBuilder('a');
        $a->addAttribute("href", $href);
        $a->addAttribute("title", "Download ".$fileName);
        $a->addAttribute("target", "_blank");
        //$a->addAttribute('class', 'clearfix');

        $a->setContent($img->render());
        return $a->render();
    }

}
