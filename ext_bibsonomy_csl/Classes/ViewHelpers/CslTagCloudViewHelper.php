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


use AcademicPuma\RestClient\Model\Tag;
use AcademicPuma\RestClient\Model\Tags;
use \TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class CslTagCloudViewHelper extends AbstractViewHelper {

    const TAG_MAX_SIZE = 2;
    const TAG_MIN_SIZE = 0.7;

    /**
     *
     * @param integer   $maxcount
     * @param Tags      $tags
     *
     * @return string
     */
    public function render($maxcount, Tags $tags) {

        $max = self::TAG_MAX_SIZE;
        $min = self::TAG_MIN_SIZE;
        
        $ret = '';
        /** @var Tag $tag  $tag */
        foreach ($tags as $tag) {
            $count = $tag->getUsercount();
            $size = ($count / $maxcount) * ($max - $min) + $min;
            $ret .= '<span style="font-size:' . sprintf("%01.2f", $size) . 'em;"><a href="' . $tag->getHref() . '" target="_blank">' . $tag->getName() . '</a></span>' . "\n";
        }

        return $ret;
    }

    private function getTagUrl(Tag $tag, $baseUrl) {

        $components = parse_url($tag->getHref());



        //TODO: Specific URL
    }
}
