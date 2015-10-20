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

use AcademicPuma\CiteProc\CiteProc;
use AcademicPuma\RestClient\Model\Bibtex;
use AcademicPuma\RestClient\Model\Post;
use AcademicPuma\RestClient\Renderer\CSLModelRenderer;
use AcademicPuma\RestClient\Util\Tex\TexDecode;
use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;
use \AcademicPuma\ExtBibsonomyCsl\Lib\JsonUtils;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl').'vendor/autoload.php';

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class CslPublicationRendererViewHelper extends AbstractViewHelper {

    /**
     *
     * @param Post $post JSON CSL source
     * @param string $xmlSource Stylesheet
     * @param string $lang Language
     * 
     * @return string 
     */
    public function render(Post $post, $xmlSource, $lang) {

        $renderer = new CSLModelRenderer();
        $csl = $renderer->render($post->getResource());
	    $lang_short = substr($lang, 0, 2);
        $citeproc = new CiteProc($xmlSource, $lang_short);

        $out = $citeproc->render($csl);

        return $out;

    }
}
