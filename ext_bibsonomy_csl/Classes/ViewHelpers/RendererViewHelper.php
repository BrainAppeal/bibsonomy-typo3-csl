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
use AcademicPuma\RestClient\Model\Post;
use AcademicPuma\RestClient\Renderer\BibtexModelRenderer;
use AcademicPuma\RestClient\Renderer\CSLModelRenderer;
use AcademicPuma\RestClient\Renderer\EndnoteModelRenderer;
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
class RendererViewHelper extends AbstractViewHelper {

    /**
     *
     * @param Post $post
     * @param string $type
     * 
     * @return string 
     */
    public function render(Post $post, $type) {


	    switch ($type) {
	        case 'csl':
		        $renderer = new CSLModelRenderer();
	            break;
		    case 'endnote':
			    $renderer = new EndnoteModelRenderer();
			    break;
		    case 'bibtex':
		    default:
			    $renderer = new BibtexModelRenderer();
	    }

        return $renderer->render($post);

    }
}
