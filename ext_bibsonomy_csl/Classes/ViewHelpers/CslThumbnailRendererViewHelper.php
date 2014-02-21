<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/Helper.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/DocumentThumbnailUrl.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/CurlHttpRequest.php";
require_once t3lib_extMgm::extPath("ext_bibsonomy_csl") . "Classes/Lib/CurlHttpResponse.php";

/**
 * Description of CslPublicationThumbnailRendererViewHelper
 *
 * @author Sebastian Böttger <boettger@cs.uni-kassel.de>
 */
class Tx_ExtBibsonomyCsl_ViewHelpers_CslThumbnailRendererViewHelper extends Tx_Fluid_Core_ViewHelper_AbstractViewHelper {
      
    /**
     * @param string $userName
     * @param string $pubHash
     * @param array $settings
     * @param array $documents
     */
    public function render($pubHash, array $settings, array $documents) {

        $userName = $documents[0]->userName;
        $fileName = $documents[0]->fileName;

        try {
            $response = $this->fetchThumbnail($settings, $userName, $pubHash, $fileName);
            $binary = $response->getBody();
        } catch (Tx_ExtBibsonomyCsl_Domain_Exception_HttpException $e) {

            error_log($e->getTraceAsString());

            //TODO: placeholder image
            $binary = "";
        }

        return '<img src="' . $this->encodeBase64Image($binary, "jpg") . '" alt="' . $fileName . '" />';
    }

    /**
     * 
     * @param type $settings
     * @param type $userName
     * @param type $pubHash
     * @param type $fileName
     * @return type
     * @throws Tx_ExtBibsonomyCsl_Domain_Exception_HttpException
     */
    private function fetchThumbnail($settings, $userName, $pubHash, $fileName) {

        $url = new Tx_ExtBibsonomyCsl_DocumentThumbnailUrl($settings, $userName, $pubHash, $fileName);
        $curlRequest = new Tx_ExtBibsonomyCsl_CurlHttpRequest($url);

        $response = $curlRequest->send();

        if ($response === false) {
            throw new Tx_ExtBibsonomyCsl_Domain_Exception_HttpException("Cannot fetch thumbnail");
        }

        return $response;
    }

    private function encodeBase64Image($binary, $fileType) {

        return 'data:image/' . $fileType . ';base64,' . base64_encode($binary);
    }

}

?>
