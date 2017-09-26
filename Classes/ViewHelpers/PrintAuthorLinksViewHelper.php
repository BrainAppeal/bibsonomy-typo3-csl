<?php

/*
 *  PUMA/BibSonomy CSL (ext_bibsonomy_csl) is a TYPO3 extension which
 *  enables users to render publication lists from PUMA or BibSonomy in
 *  various styles.
 *
 *  Copyright notice
 *  (c) 2015 Sebastian Böttger <seboettg@gmail.com>
 *
 *  HothoData GmbH (http://www.academic-puma.de)
 *  Knowledge and Data Engineering Group (University of Kassel)
 *
 *  All rights reserved
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace AcademicPuma\ExtBibsonomyCsl\ViewHelpers;

use AcademicPuma\ExtBibsonomyCsl\Lib\Helper;
use AcademicPuma\RestClient\Model\Post;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl') . 'vendor/autoload.php';

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Kevin Choong <kevin.choong@ymail.com>
 */
class PrintAuthorLinksViewHelper extends AbstractViewHelper
{

    /**
     * @param string mode
     * @param array $settings
     *
     * @return string
     * @throws \Exception
     */
    public function render($mode, array $settings)
    {

        if ($mode == 'publication') {
            $listOfAuthorLinks = explode("\n", trim($settings['bib_link_personal']));
            $content = '';
            if (sizeof($listOfAuthorLinks) > 1) {
                // Multiple items in the list -> list of authors with links
                foreach($listOfAuthorLinks as $entry) {
                    $content .= $entry . '#<br/>';
                }
                $content = substr($content, 0, strlen($content) - 6);
            } else {
                // Maximum of 1 element in the list, either link to text-file or one author only
                $content .= $listOfAuthorLinks[0];
            }

            return '<div id="tx-extbibsonomy-csl-author-links" class="tx-extbibsonomy-csl-author-links">' . $content .
                '</div>';
        }

        return '';

    }
}