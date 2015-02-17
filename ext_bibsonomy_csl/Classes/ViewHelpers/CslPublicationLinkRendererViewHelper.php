<?php
namespace Academicpuma\ExtBibsonomyCsl\ViewHelpers;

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

use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility as ExtensionManagementUtility;
use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper as AbstractViewHelper;

use \Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonDecodeException as JsonDecodeException;
use \Academicpuma\ExtBibsonomyCsl\Lib\Url as Url;
use \Academicpuma\ExtBibsonomyCsl\Lib\JsonUtils as JsonUtils;

include_once(\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl').'vendor/autoload.php');

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class CslPublicationLinkRendererViewHelper extends AbstractViewHelper {
    

    /**
     * 
     * @param string $jsonSource
     * @param string $host
     * @param boolean $linkAbstract
     * @param boolean $linkBibtex
     * @param boolean $linkEndnote
     * @param boolean $linkUrl
     * @param boolean $linkDocument
     * @return string
     * @throws Tx_ExtBibsonomyCsl_Domain_Exception_JsonDecodeException
     */
    public function render($jsonSource, $host = "http://www.bibsonomy.org", $linkAbstract = false, $linkBibtex = false, $linkEndnote = false, $linkUrl = false, $linkDocument = false) {
        
        try {
            $object = JsonUtils::jsonDecode($jsonSource);
        } catch(\Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonDecodeException $e) {
            echo $e->getMessage();
        }
        
        $out = '<div class="tx-extbibsonomycsl-bib-links">';
        
        if ($linkAbstract && !empty($object->abstract)) {
            $out .= '<span class="tx-extbibsonomycsl-bib-link abstract">[<a rel="abs-'.$object->id.'" href="#">Abstract</a>]</span>';
        }
        
        if ($linkBibtex) {
            $uriBuilder = $this->controllerContext->getUriBuilder();
            $uri = $uriBuilder->uriFor(
                    'bibtex', 
                    array("userName" => substr($object->id, 32), "intraHash" => substr($object->id, 0, 32)), 
                    'Publication', 
                    'extbibsonomycsl', 
                    'publicationlist');
            
            $out .= '<span class="tx-extbibsonomycsl-bib-link bibtex">[<a rel="bib-'.$object->id.'" href="'.$uri.'">BibTeX</a>]</span>';
        }
        
        if ($linkEndnote) {
            $uriBuilder = $this->controllerContext->getUriBuilder();
            $uri = $uriBuilder->uriFor(
                    'endnote', 
                    array("userName" => substr($object->id, 32), "intraHash" => substr($object->id, 0, 32)), 
                    'Publication', 
                    'extbibsonomycsl', 
                    'publicationlist');
            
            $out .= '<span class="tx-extbibsonomycsl-bib-link endnote">[<a rel="end-'.$object->id.'" href="'.$uri.'">Endnote</a>]</span>';
        }
        
        if ($linkUrl && !empty($object->URL)) {
            $components = parse_url($object->URL);
            $qry = $components["query"];
            unset($components["query"]);
            $url = Url::http_build_url($components);

            $out .= '<span class="tx-extbibsonomycsl-bib-link url">[<a href="' . $url . '?' . urlencode($qry) . '" target="_blank">URL</a>]</span> ';
        }
       
        if ($linkDocument && !empty($object->documents)) {
            
            $action = "download"; 
            $arguments = array("intraHash" => substr($object->id, 0, 32), "fileName" => $object->documents[0]->fileName, "userName" => $object->documents[0]->userName);
            $controller = "Document";
            $extensionName = "extbibsonomycsl"; 
            $pluginName = "publicationlist";

            $uriBuilder = $this->controllerContext->getUriBuilder();
            $uri = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);

            $tag = new \TYPO3\CMS\Fluid\Core\ViewHelper\TagBuilder('a');
            $tag->addAttribute('href', $uri);
            $tag->addAttribute('target', '_blank');
            $tag->setContent('PDF');
            $tag->forceClosingTag(TRUE);
            $link = $tag->render();
            $out .= '<span class="tx-extbibsonomycsl-bib-link doc">['.$link.']</span> ';
        }
        
        $out .= '</div><!-- /.tx-extbibsonomycsl-bib-links -->';
        $out .= '<div class="clearfix">&nbsp;</div>';
        if ($linkAbstract && !empty($object->abstract)) {
            $out .= '<div class="tx-extbibsonomycsl-bib-collapse tx-extbibsonomycsl-pub-abstract" style="display:none;" id="abs-' . $object->id . '">' . nl2br(htmlspecialchars($object->abstract)) . '</div>';
        }

        if($linkBibtex) {
            
            $out .= '<div class="tx-extbibsonomycsl-bib-collapse tx-extbibsonomycsl-pub-bibtex" style="display:none;" id="bib-' . $object->id . '">' .
                    '<img src="' . ExtensionManagementUtility::extRelPath('ext_bibsonomy_csl') . '/Resources/Public/Icons/loading.gif'.'" alt="loading" />' .
                    '</div>';
        }
        
        if($linkEndnote) {
            
            $out .= '<div class="tx-extbibsonomycsl-bib-collapse tx-extbibsonomycsl-pub-endnote" style="display:none;" id="end-' . $object->id . '">' .
                    '<img src="' . ExtensionManagementUtility::extRelPath('ext_bibsonomy_csl') . '/Resources/Public/Icons/loading.gif'.'" alt="loading" />' .
                    '</div>';
        }
        return $out;
    }
}
