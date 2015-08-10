<?php
namespace AcademicPuma\ExtBibsonomyCsl\Lib;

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

use AcademicPuma\ExtBibsonomyCsl\Domain\Exception\AuthenticationException;
use AcademicPuma\ExtBibsonomyCsl\Domain\Model\Authentication;
use AcademicPuma\RestClient\Accessor\BasicAuthAccessor;
use AcademicPuma\RestClient\Accessor\OAuthAccessor;
use \TYPO3\CMS\Core\Utility\GeneralUtility;
use \AcademicPuma\ExtBibsonomyCsl\Domain\Exception\InvalidStylesheetException;
use TYPO3\CMS\Extbase\Utility\DebuggerUtility;

/**
 * Helper Class
 *
 * @package ext_bibsonomy_csl
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @author Sebastian Böttger
 */
class Helper {

    /**
     * creates list of citation stylesheet items for the flexform in frontend 
     * plugin.
     * 
     * @param array $config
     * @return array 
     */
    public function user_getLayouts($config) {

        global $GLOBALS;
        $userId = $GLOBALS["BE_USER"]->user["uid"];

        //$select_fields, $from_table, $where_clause, $groupBy = '', $orderBy = '', $limit = ''
        $defaultResult = $GLOBALS['TYPO3_DB']->exec_SELECTquery(
                'id,title', 'tx_extbibsonomycsl_domain_model_citationstylesheet', '`cruser_id` = 0 AND `deleted` = 0', '', 'cruser_id ASC', '');
        $i = 0;

        while ($row = $defaultResult->fetch_row()) {
            $config['items'][$i++] = array($row[1], $row[0]);
        }

        $result = $GLOBALS['TYPO3_DB']->exec_SELECTquery(
            'id,title', 'tx_extbibsonomycsl_domain_model_citationstylesheet', '`cruser_id` = '.$userId.' AND `deleted` = 0', '', 'cruser_id ASC', '');

        if ($result->num_rows > 0) {
            $config['items'][$i++] = array('---------------------', '');
            while ($row = $result->fetch_row()) {
                $config['items'][$i++] = array($row[1], $row[0]);
            }
        }

        $result->close();

        return $config;
    }
    
    /**
     * 
     * @param type $config
     */
    public function user_getLocales($config) {
        
        $path = \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::extPath('ext_bibsonomy_csl') . 'vendor/citation-style-language/locales';
        $handle = opendir($path);
        if ($handle) {
            $i = 0;
            while (false !== ($file = readdir($handle))) {
                if (false !== strpos($file, 'xml')) {
                    $lang = substr($file, 8, 5);
                    $lang_short = substr($lang, 0, 2);
                    $config['items'][$i++] = array($lang, $lang_short);
                }
            }
            closedir($handle);
        }
        return $config;
    }
    
    public function user_getHosts($config) {
	    $confArray = unserialize($GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl']);

        $serverListUrl = $confArray['instanceListUrl'];

        $ch = curl_init();
        $header[] = 'Cache-Control: no-transform,public,max-age=86400,s-maxage=259200';
        
        curl_setopt($ch, CURLOPT_URL, $serverListUrl);
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header); 
        $responseBody = curl_exec($ch);
        
        curl_close($ch);

        GeneralUtility::devLog( $message,
                                'ext_bibsonomy',
                                1,
                                array($responseBody));

        
        $serverList = json_decode($responseBody);
        
        $i = 0;
        $config['items'][$i] = array('BibSonomy', 'http://www.bibsonomy.org/');
        
        foreach($serverList->server as $server) {
            $config['items'][++$i] = array($server->instanceName, $server->instanceUrl);
        }
        
        return $config;
    }
    /**
     * @param array $config
     * @return array
     */
    public function user_getAuth($config) {

        global $GLOBALS;
        $userId = $GLOBALS["BE_USER"]->user["uid"];

        //$select_fields, $from_table, $where_clause, $groupBy = '', $orderBy = '', $limit = ''
        $result = $GLOBALS['TYPO3_DB']->exec_SELECTquery(
            'host_user_name,host_api_key,enable_o_auth,uid', 'tx_extbibsonomycsl_domain_model_authentication', "`cruser_id` = '".$userId."'", '', 'cruser_id', '');
        $i = 0;
        $config['items'][$i++] = array("I want to configure an individual Basic Auth below", -1);
        while ($row = $result->fetch_row()) {
            if ($row[2] == 0) {
                $config['items'][$i++] = array($row[0]." (BasicAuth)", $row[3]);
            } else {
                $config['items'][$i++] = array($row[0]." (OAuth)", $row[3]);
            }
        }

        $result->close();
        return $config;
    }
    /**
     * Creates an object of type Tx_ExtBibsonomyCsl_Domain_Model_CitationStylesheet
     * from the given xml code and PID. The xml code will be parsed for a
     * "title"-Tag and a "id"-Tag.
     *
     * @param string $xmlSource
     * @param integer $pid
     *
     * @return \AcademicPuma\ExtBibsonomyCsl\Domain\Model\CitationStylesheet
     * @throws InvalidStylesheetException
     */
    public static function createStylesheetObject($xmlSource, $pid = 0) {

        $xml = new \DOMDocument();
        if (!$xml->loadXML($xmlSource)) {
            throw new InvalidStylesheetException('Stylesheet is not valid');
        }
        $title = $xml->getElementsByTagName("title")->item(0)->nodeValue;
        $id = $xml->getElementsByTagName("id")->item(0)->nodeValue;

        if (empty($title) || empty($id)) {
            throw new InvalidStylesheetException('Stylesheet is not valid: Title and ID missing.');
        }

        $stylesheet = GeneralUtility::makeInstance('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Model\\CitationStylesheet');
        $stylesheet->setTitle($title);
        $stylesheet->setId($id);
        $stylesheet->setXmlSource($xmlSource);
        $stylesheet->setPid($pid);

        return $stylesheet;
    }


    public static function createAuthenticationObject($hostUserName, $hostApiKey) {
        /** @var Authentication  $authentication */
        $authentication = GeneralUtility::makeInstance('\\AcademicPuma\\ExtBibsonomyCsl\\Domain\\Model\\Authentication');
        $authentication->setHostUserName($hostUserName);
        $authentication->setHostApiKey($hostApiKey);
        $authentication->setEnableOAuth(false);
        $authentication->setSerializedAccessToken('');
        $authentication->setAccessTokenCreateDate(new \DateTime());
        $authentication->setPid(0);
        return $authentication;
    }


    /**
     * Opens and reads a file into a variable. Then, the charset will be checked 
     * and adjusted if necessary. It returns the variable.
     * 
     * @param string $filename name with path to the file
     * @param string $charset = 'UTF-8' 
     * @return string 
     */
    public static function getDataFromCSLFile($filename, $charset = 'UTF-8') {
        //debug($filename);
        if (floatval(phpversion()) >= 4.3) {
            $data = file_get_contents($filename);
        } else {
            if (!file_exists($filename)) {
                return -3;
            }

            $filehandle = fopen($filename, 'r');

            if (!$filehandle) {
                return -2;
            }

            $data = '';

            while (!feof($filehandle)) {

                $data .= fread($filehandle, filesize($filename));
            }

            fclose($filehandle);
        }

        if (( $encoding = mb_detect_encoding($data, 'auto', true) ) != $charset) {

            $data = mb_convert_encoding($data, $charset, $encoding);
        }

        return $data;
    }

    /**
     * replaces all characters that are not a-z, A-Z, 0-9 with 
     * underscore character _
     * 
     * @param string $string
     * @return string
     */
    public static function replaceSpecialCharacters($string) {

        return preg_replace(array("![,./\ ]!", "![^a-zA-Z0-9]!"), "_", $string);
    }

    /**
     * 
     * expects author stdClass with attribute family (for lastname) and given for (given name)
     * @param array<stdClass> $authors
     * @return string
     */
    public static function concatAuthors(array $authors) {

        $str = "";

        foreach ($authors as $author) {
            $str .= $author->family . ", " . $author->given . '; ';
        }

        return $str;
    }

    /**
     * Debugs a SQL query from a QueryResult
     *
     * @param \TYPO3\CMS\Extbase\Persistence\Generic\QueryResult $queryResult
     * @param boolean $explainOutput
     * @return void
     */
    public static function debugQuery(\TYPO3\CMS\Extbase\Persistence\Generic\QueryResult $queryResult, $explainOutput = FALSE){
        $GLOBALS['TYPO3_DB']->debugOuput = 2;
        if($explainOutput){
            $GLOBALS['TYPO3_DB']->explainOutput = true;
        }
        $GLOBALS['TYPO3_DB']->store_lastBuiltQuery = true;
        $queryResult->toArray();
        //DebuggerUtility::var_dump();
        echo "<pre>";
        print_r($GLOBALS['TYPO3_DB']->debug_lastBuiltQuery);
        echo "</pre>";
        $GLOBALS['TYPO3_DB']->store_lastBuiltQuery = false;
        $GLOBALS['TYPO3_DB']->explainOutput = false;
        $GLOBALS['TYPO3_DB']->debugOuput = false;
    }

    /**
     * @param array|Authentication $auth
     *
     * @return BasicAuthAccessor|OAuthAccessor
     * @throws AuthenticationException
     */
    public static function makeAccessor($auth) {
        $confArray = unserialize($GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf']['ext_bibsonomy_csl']);

        $host = $confArray['defaultHostSystemUrl'];
        $apiUser = $apiKey = '';
        $basicAuth = true;

        if (is_array($auth)) {
            if ($auth["bib_login_name"] == "" || $auth["bib_api_key"] == "") {
                throw new AuthenticationException("User name or API key for REST API was not set.");
            }
            $apiUser = $auth["bib_login_name"];
            $apiKey = $auth["bib_api_key"];
            $host = $auth['bib_server'];
        } else {
            if (!$auth->getEnableOAuth()) {
                $apiUser = $auth->getHostUserName();
                $apiKey = $auth->getHostApiKey();
            } else {
                $basicAuth = false;
            }
        }

        if ($basicAuth) {

            $accessor = new BasicAuthAccessor($host, $apiUser, $apiKey);
        } else {

            $accessor = new OAuthAccessor(
                $host,
                unserialize($auth->getSerializedAccessToken()),
                $confArray['oauthConsumerToken'],
                $confArray['oauthConsumerSecret']
            );
        }
        return $accessor;
    }
}
