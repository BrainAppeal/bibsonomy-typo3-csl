<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . 'Classes/Lib/Url.php';

/**
 * Description of Tx_ExtBibsonomyCsl_ThumbnailUrl
 *
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class Tx_ExtBibsonomyCsl_DocumentUrl extends Tx_ExtBibsonomyCsl_Url {

    /**
     * owner's userName of the publication
     * 
     * @var string $userName 
     */
    private $userName;
    
    /**
     * intraHash of the publication
     * 
     * @var string $pubHash 
     */
    private $pubHash;
    
    /**
     * filename of the document
     * 
     * @var string $fileName 
     */
    private $fileName;
    
    /**
     * fetch document or preview?
     * 
     * @var boolean|string 
     */
    private $preview;
    
    /**
     * 
     * @param array $settings
     * @param string $userName
     * @param string $pubHash
     * @param string $fileName
     * @param boolean|string $preview
     */
    public function __construct($settings, $userName, $pubHash, $fileName, $preview = "SMALL") {
        
        $this->userName = $userName;
        $this->pubHash = $pubHash;
        $this->fileName = $fileName;
        $this->preview = $preview;
        
        parent::__construct($settings);
    }
    
    /**
     * initializes the url for a document request
     * @throws Tx_ExtBibsonomyCsl_Domain_Exception_AuthenticationException
     */
    protected function initForBibsonomyAPI() {

        //parse baseUrl
        $components = parse_url($this->settings["bib_server"]);

        //check authentication
        if (empty($this->settings["bib_login_name"]) || empty($this->settings["bib_api_key"])) {
            throw new Tx_ExtBibsonomyCsl_Domain_Exception_AuthenticationException("User name or API key for REST API was not set.");
        }
        
        //set user/pass for authentication
        $components["user"] = $this->settings["bib_login_name"];
        $components["pass"] = $this->settings["bib_api_key"];

        //set api path for getting thumbs
        $components["path"] =   "/api/users/" . $this->userName . 
                                "/posts/"     . $this->pubHash  .
                                "/documents/" . $this->fileName;
        
        //preview requested?
        if($this->preview !== false) {

            $components["query"] = http_build_query(array('preview' => $this->preview));
        }
        
        $this->components = $components;
    }
    
    /**
     * 
     * @return string
     */
    public function getUserName() {
        return $this->userName;
    }
    
    /**
     * 
     * @return string
     */
    public function getPubHash() {
        return $this->pubHash;
    }
    
    /**
     * 
     * @return string
     */
    public function getFileName() {
        return $this->fileName;
    }
    
    /**
     * 
     * @return boolean|string
     */
    public function getPreview() {
        return $this->preview;
    }
}

