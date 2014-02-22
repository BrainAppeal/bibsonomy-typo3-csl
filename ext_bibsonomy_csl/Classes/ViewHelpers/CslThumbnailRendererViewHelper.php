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
     * @param string $userName
     * @param string $pubHash
     * @param array $documents
     * @param string $preview
     */
    public function render($pubHash, array $documents = array(), $preview = "small") {

        $userName = $documents[0]->userName;
        $fileName = $documents[0]->fileName;

        $action = "preview";
        $arguments = array("intraHash" => $pubHash, "fileName" => $fileName, "userName" => $userName, "preview" => $preview);
        $controller = "Document";
        $extensionName = "extbibsonomycsl";
        $pluginName = "publicationlist";

        $uriBuilder = $this->controllerContext->getUriBuilder();
        $uri = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);

        $tag = new Tx_Fluid_Core_ViewHelper_TagBuilder('img');
        $tag->addAttribute('src', $uri);
        $tag->addAttribute('alt', $fileName);

        $tag->forceClosingTag(TRUE);

        return $tag->render();
    }

}
