<?php
namespace Academicpuma\ExtBibsonomyCsl\Lib;

/*
 * Copyright (C) 2015 Sebastian Böttger
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

use Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonDecodeException as JsonDecodeException;
use Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonEncodeException as JsonEncodeException;

/**
 * JsonUtils helps to decode JSON and encode stdClass objects into JSON
 *
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class JsonUtils {
    
    /**
     * Encodes a stdClass object into a stdClass string
     * 
     * @throws \Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonEncodeException
     * @param stdClass $stdObject
     * @return string jsonString
     */
    public static function jsonEncode(\stdClass $stdObject) {
        $jsonString = json_encode($stdObject);
        if(false === $jsonString) {
            throw new JsonEncodeException("JSON error: Error while encoding object to json.");
        }
        return $jsonString;
    }
    
    /**
     * Decodes a json formatted string into a stdClass object
     * 
     * @throws \Academicpuma\ExtBibsonomyCsl\Domain\Exception\JsonDecodeException
     * @param string $jsonString
     * @param boolean $assoc allow/disallow associative arrays
     * @return string stdObject
     */
    public static function jsonDecode($jsonString, $assoc = false) {
        $stdObject = json_decode($jsonString, $assoc); 
        $msg = self::getJsonErrorMsg();
        if($msg !== false) {
            throw new JsonDecodeException("JSON error: ".$msg);
        }
        return $stdObject;
    }

    /**
     * 
     * @return string|boolean Error message, if JSON error occured, otherwise false
     */
    private static function getJsonErrorMsg() {
        
        switch(json_last_error()) {
            case JSON_ERROR_NONE:
                return false;
            case JSON_ERROR_DEPTH:
                return 'Maximum stack depth exceeded';
            case JSON_ERROR_STATE_MISMATCH:
                return 'Underflow or the modes mismatch';
            case JSON_ERROR_CTRL_CHAR:
                return 'Unexpected control character found';
            case JSON_ERROR_SYNTAX:
                return 'Syntax error, malformed JSON';
            case JSON_ERROR_UTF8:
                return 'Malformed UTF-8 characters, possibly incorrectly encoded';
            default:
                return 'Unknown error';
        }
    }

}
