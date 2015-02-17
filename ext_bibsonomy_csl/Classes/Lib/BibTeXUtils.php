<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace Academicpuma\ExtBibsonomyCsl\Lib;

/**
 * Description of BibTeXUtils
 *
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class BibTeXUtils {
    
    public static $fields = array(
        "address",
        "annote",
        "author",
        "booktitle",
        "chapter",
        "crossref",
        "edition",
        "editor",
        "eprint",
        "howpublished",
        "institution",
        "journal",
        "month",
        "note",
        "number",
        "organization",
        "pages",
        "publisher",
        "school",
        "series",
        "title",
        "type",
        "url",
        "volume",
        "year"
    );
    
    static $entrytypes = array(
        
        "article",
        "book",
        "booklet",
        "conference",
        "inbook",
        "incollection",
        "inproceedings",
        "manual",
        "masterthesis",
        "misc",
        "phdthesis",
        "proceedings",
        "techreport",
        "unpublished"
    );
    
    public static function bibtexFormatter(stdClass $bibtex) {
        
        $str = '@';
        
        if(isset($bibtex->entrytype) && in_array($bibtex->entrytype, self::$entrytypes)) {
            $str .= $bibtex->entrytype . '{';
        } else {
            $str .= 'misc{';
        }
        
        $str .= $bibtex->bibtexKey . ",\n";
        
        foreach($bibtex as $key => $value) {
            
            switch($key) {
            
            default:
                if(in_array($key, self::$fields)) {
                    $str .= "\t".$key." = {".$value."},\n";
                }
            }
        }
        
        //remove last ",\n"
        if(substr($str, strlen($str)-2, 1) === ",") {
            $str = substr($str, 0, strlen($str)-2);
        }
        
        //append closing bracket }
        $str .= "\n}";
        
        return $str;
    }
}
