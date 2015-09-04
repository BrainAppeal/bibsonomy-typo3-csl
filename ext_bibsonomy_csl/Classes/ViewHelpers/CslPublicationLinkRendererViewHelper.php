<?php
namespace AcademicPuma\ExtBibsonomyCsl\ViewHelpers;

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

use AcademicPuma\RestClient\Model\Post;
use AcademicPuma\RestClient\Renderer\BibtexModelRenderer;
use AcademicPuma\RestClient\Renderer\EndnoteModelRenderer;
use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;
use \TYPO3\CMS\Fluid\Core\ViewHelper\TagBuilder;

use \AcademicPuma\ExtBibsonomyCsl\Lib\Url;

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
     * @param Post $post
     * @param string $host
     * @param boolean $linkAbstract
     * @param boolean $linkBibtex
     * @param boolean $linkEndnote
     * @param boolean $linkUrl
     * @param boolean $linkDocument
     * @param boolean $enableDetailsPage
     * @param integer $detailsPageUid
     *
     * @return string
     */
    public function render(Post $post, $host = "http://www.bibsonomy.org", $linkAbstract = false, $linkBibtex = false, $linkEndnote = false, $linkUrl = false, $linkDocument = false, $enableDetailsPage = false, $detailsPageUid = 0) {
        

        
        $out = '<div class="tx-extbibsonomycsl-bib-links">';

        $id = $post->getResource()->getIntraHash() . $post->getUser()->getName();
        $abstract = $post->getResource()->getBibtexAbstract();

        if ($linkAbstract && !empty($abstract)) {

            $out .= '<span class="tx-extbibsonomycsl-bib-link abstract">[<a rel="abs-' . $id .'" href="#">Abstract</a>]</span>';
        }
        
        if ($linkBibtex) {
            $uriBuilder = $this->controllerContext->getUriBuilder();
            $uri = $uriBuilder->uriFor(
                    'bibtex', 
                    array("userName" => substr($id, 32), "intraHash" => substr($id, 0, 32)),
                    'Publication', 
                    'extbibsonomycsl', 
                    'publicationlist');
            
            $out .= '<span class="tx-extbibsonomycsl-bib-link bibtex">[<a rel="bib-'.$id.'" href="'.$uri.'">BibTeX</a>]</span>';
        }
        
        if ($linkEndnote) {
            $uriBuilder = $this->controllerContext->getUriBuilder();
            $uri = $uriBuilder->uriFor(
                    'endnote', 
                    array("userName" => substr($id, 32), "intraHash" => substr($id, 0, 32)),
                    'Publication', 
                    'extbibsonomycsl', 
                    'publicationlist');
            
            $out .= '<span class="tx-extbibsonomycsl-bib-link endnote">[<a rel="end-'.$id.'" href="'.$uri.'">Endnote</a>]</span>';
        }

        $bibUrl = $post->getResource()->getUrl();
        if ($linkUrl && !empty($bibUrl)) {
            $components = parse_url($bibUrl);
            $qry = $components["query"];
            unset($components["query"]);
            $url = Url::http_build_url($components);

            $out .= '<span class="tx-extbibsonomycsl-bib-link url">[<a href="' . $url . '?' . urlencode($qry) . '" target="_blank">URL</a>]</span> ';
        }

        $documents = $post->getDocuments();
        if ($linkDocument && !empty($documents)) {
            
            $action = "download"; 
            $arguments = array("intraHash" => substr($id, 0, 32), "fileName" => $post->getDocuments()[0]->getFileName(), "userName" => $post->getUser()->getName());
            $controller = "Document";
            $extensionName = "extbibsonomycsl"; 
            $pluginName = "publicationlist";

            $uriBuilder = $this->controllerContext->getUriBuilder();
            $uri = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);

            $tag = new TagBuilder('a');
            $tag->addAttribute('href', $uri);
            $tag->addAttribute('target', '_blank');
            $tag->setContent('PDF');
            $tag->forceClosingTag(TRUE);
            $link = $tag->render();
            $out .= '<span class="tx-extbibsonomycsl-bib-link doc">['.$link.']</span> ';
        }


        if ($enableDetailsPage == true && $detailsPageUid !== 0) {
            $action = "details";
            $arguments = array("intraHash" => substr($id, 0, 32), "userName" => $post->getUser()->getName());
            $controller = "Publication";
            $extensionName = "extbibsonomycsl";
            $pluginName = "publicationdetails";

            $uriBuilder = $this->controllerContext->getUriBuilder();

            $uriBuilder->setTargetPageUid($detailsPageUid);

            $uri = $uriBuilder->uriFor($action, $arguments, $controller, $extensionName, $pluginName);
            $tag = new TagBuilder('a');
            $tag->addAttribute('href', $uri);
            $tag->setContent('Details');
            $tag->forceClosingTag(TRUE);
            $out .= '<span class="tx-extbibsonomycsl-bib-link details">['.$tag->render().']</span>';
        }

        $out .= '</div><!-- /.tx-extbibsonomycsl-bib-links -->';
        $out .= '<div class="clearfix">&nbsp;</div>';
        if ($linkAbstract && !empty($abstract)) {
            $out .= '<div class="tx-extbibsonomycsl-bib-collapse tx-extbibsonomycsl-pub-abstract" style="display:none;" id="abs-' . $id . '">' . nl2br(htmlspecialchars($abstract)) . '</div>';
        }

        if($linkBibtex) {
            $bibtexRenderer = new BibtexModelRenderer();
            $out .= '<div class="tx-extbibsonomycsl-bib-collapse tx-extbibsonomycsl-pub-bibtex" style="display:none;" id="bib-' . $id . '">' .
                    '<textarea style="width: 100%" cols="40" rows="6">' .
                    $bibtexRenderer->render($post) .
                    '</textarea>' .
                    '</div>';
        }
        
        if($linkEndnote) {
            $endnoteRenderer = new EndnoteModelRenderer($post);
            $out .= '<div class="tx-extbibsonomycsl-bib-collapse tx-extbibsonomycsl-pub-endnote" style="display:none;" id="end-' . $id . '">' .
                    '<textarea style="width: 100%" cols="40" rows="6">' .
                    $endnoteRenderer->render($post) .
                    '</textarea>' .
                    '</div>';
        }
        return $out;
    }
}
