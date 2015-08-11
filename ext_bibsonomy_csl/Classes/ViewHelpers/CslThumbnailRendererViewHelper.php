<?php
namespace AcademicPuma\ExtBibsonomyCsl\ViewHelpers;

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

use AcademicPuma\RestClient\Model\Post;
use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;
use \TYPO3\CMS\Fluid\Core\ViewHelper\TagBuilder;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class CslThumbnailRendererViewHelper extends AbstractViewHelper {

    /**
     *
     * @param Post $post
     * @param string $preview
     * @param string $width
     * @param boolean $linkDocument
     *
     * @return string
     * @internal param string $pubHash
     * @internal param array $settings
     * @internal param array $documents
     */
    public function render(Post $post, $preview = "SMALL", $width = "57", $linkDocument = true) {

        $documents = $post->getDocuments();

        $userName = $post->getUser()->getName();
        $fileName = $documents[0]->getFileName();
        $action = "preview";
        $arguments = array("intraHash" => $post->getResource()->getIntraHash(), "fileName" => $fileName, "userName" => $userName, "preview" => $preview);
        $controller = "Document";
        $extensionName = "extbibsonomycsl";
        $pluginName = "publicationlist";

        $uriBuilder = $this->controllerContext->getUriBuilder();
        $uriBuilder->reset();
        $src = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);
        
        $arguments['preview'] = "LARGE";
        $large = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);
        
        $img = new TagBuilder('img');
        $img->addAttribute('src', $src);
        $img->addAttribute('alt', $fileName);
        $img->addAttribute('style', 'width: '.$width.'px;');
        $img->addAttribute("onmouseover", "showtrail('".$large."');"); 
        $img->addAttribute("onmouseout","hidetrail();");
        $img->forceClosingTag(TRUE);

        if($linkDocument) {
            unset($arguments['preview']);
            $href = $uriBuilder->uriFor("download", $arguments, $controller, $extensionName, $pluginName);
            $a = new TagBuilder('a');
            $a->addAttribute("href", $href);
            $a->addAttribute("title", "Download ".$fileName);
            $a->addAttribute("target", "_blank");
            $a->setContent($img->render());
            return $a->render();
        } else {
            return '<span>'.$img->render().'</span>';
        }
    }
}
