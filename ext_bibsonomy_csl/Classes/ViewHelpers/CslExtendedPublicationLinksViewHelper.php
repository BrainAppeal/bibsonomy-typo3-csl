<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CslExtendedPublicationLinks
 *
 * @author sebastian
 */
class CslExtendedPublicationLinksViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {
    
    public function render( $object, $host) {
        
        if (!empty($object->abstract)) {
            $out .= '<span class="biblink abstract">[<a href="javascript:toggle(\'abs\', \'' . $object->id . '\')">Abstract</a>]</span>';
        }

        $out .= '<span class="biblink bibtex">[<a href="javascript:toggle(\'bib\', \'' . $object->id . '\')">BibTeX</a>]</span>';


        if (!empty($object->URL)) {
            $components = parse_url($object->URL);
            $qry = $components["query"];
            unset($components["query"]);
            $url = Tx_ExtBibsonomyCsl_Url::http_build_url($components);

            $out .= '<span class="biblink pdf">[<a href="' . $url . '?' . str_replace('&', '&amp;', $qry) . '" target="_blank">URL</a>]</span> ';
        }
        
        $out .= '<div style="clear: left"> </div>';
        /*
        if(!empty($object->documents)) {
            $out .= '<br /><ul>';
            foreach($object->documents as $document) {
                $out .= '<li>'.$document->fileName.'</li>';
            }
            $out .= '</ul>';
        }                    
        */
        if (!empty($object->abstract)) {
            $out .= '<div style="margin-bottom: 1em; padding: 0.5em 0 1em 1em; border-left: #ccc 1px solid; display:none;" id="abs-' . $object->id . '">' . htmlspecialchars($object->abstract) . '</div>';
        }

        $out .= '<div style="margin-bottom: 1em; padding-left: 0.5em 0 1em 1em; border-left: #ccc 1px solid; display:none;" id="bib-' . $object->id . '"><iframe src="' . $host . 'bib/bibtex/2' . substr($object->id, 0, 32) . '?bibtex.entriesPerPage=1" style="width: 100%; height: 100px; font-size: 0.7em;" src="../../../index.htm"></iframe></div>';

    }
}

?>
