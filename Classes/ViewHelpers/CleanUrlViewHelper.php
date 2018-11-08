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


use AcademicPuma\RestClient\Model\Post;
use TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl') . 'vendor/autoload.php';

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Kevin Choong <kch@cs.uni-kassel.de>
 */
class CleanUrlViewHelper extends AbstractViewHelper
{

    /**
     *
     * @param string $mode
     * @param Post $post
     *
     * @return string
     *
     */
    public function render($mode, Post $post)
    {

        $allowed_modes = array("download", "preview", "details");
        if (in_array($mode, $allowed_modes)) {
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
            $host = $_SERVER[HTTP_HOST];
            $request_uri = $_SERVER['HTTP_HOST'];
            $intraHash = $post->getResource()->getIntraHash();

            $new_url = $protocol . '://' . $host . '/puma/' . $intraHash . '/' . $mode . '/';
            if ($mode == "download") {
                $fileName = $post->getDocuments()[0]->getFileName();
                $new_url .= $fileName;
            }

            return '<span class="tx-extbibsonomycsl-bib-link url"> [ <a href="' . $new_url . '">' . $mode . '</a> ] </span>';
        }

        return '';


    }
}
