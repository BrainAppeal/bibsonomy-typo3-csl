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
use AcademicPuma\RestClient\Util\Person;
use TYPO3\CMS\Fluid\Core\ViewHelper\AbstractViewHelper;

require_once \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl') . 'vendor/autoload.php';

/**
 *
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class PrintPersonalViewHelper extends AbstractViewHelper
{

    /**
     * @param Post $post
     * @param array $settings
     *
     * @return string
     * @throws \Exception
     */
    public function render(Post $post, array $settings)
    {
        $array = explode("\n", $settings['bib_link_personal']);
        $content = '';
        $authors = Person::createPersonsListFromString($post->getResource()->getAuthor());
        foreach($authors as $author) {
            foreach($array as $entry) {
                $entry = explode('; ', $entry);
                if (strpos($entry[0], substr($author, 0, strpos($author, ','))) === 0) {
                    $content .= '<p>' . $entry[0]
                        . ' Website: <a href="http://' . $entry[1] . '">' . $entry[1] . '</a>'
                        . ' E-Mail: <a href="mailto:' . $entry[2] . '">' . $entry[2] . '</a></p>';
                }
            }
        }

        if (!empty($content)) {
            return $this->createModal($content, $post->getResource()->getInterHash());
        }

        return ' ';
    }


    /**
     * Generates a HTML modal with bootstrap, which is already used in TYPO3
     * @param $content  string  Websites and e-mails of the authors involved in this post
     * @param $modalid  string  Unique id for the modal using the interhash of bibsonomy
     * @return          string  HTML modal
     */
    public function createModal($content, $modalid)
    {
        return '<span class="tx-extbibsonomycsl-bib-link">[<a href="#" data-toggle="modal" data-target="#modal' .
            $modalid . '"> Personal </a>]</span>
            <div id="modal' . $modalid . '" class="modal fade" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Personal information of the authors</h4>
                        </div>
                        <div class="modal-body">' . $content . '</div>
                    </div>
                </div>
            </div>';
    }
}