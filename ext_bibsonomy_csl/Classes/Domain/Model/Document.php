<?php
namespace Academicpuma\ExtBibsonomyCsl\Domain\Model;

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */


/**
 * Description of Document
 *
 * @author sebastian
 */
class Document extends \TYPO3\CMS\Extbase\DomainObject\AbstractValueObject {

    
    /**
     * id
     * @var string
     */
    private $id;
    
    /**
     * fileName
     *
     * @var string
     * @validate NotEmpty
     */
    private $fileName;

    /**
     * userName
     *
     * @var string
     * @validate NotEmpty
     */
    private $userName;

    /**
     * fileHash
     *
     * @var string
     * @validate NotEmpty
     */
    private $fileHash;

    /**
     * md5Hash
     *
     * @var string
     * @validate NotEmpty
     */
    private $md5hash;

    
    /**
     * 
     * @return string $id
     */
    public function getId() {
        return $this->id;
    }
    
    /**
     * 
     * @param string $id
     * @return void
     */
    public function setId($id) {
        $this->id = $id;
    }
    
    /**
     * @return string $md5Hash
     */
    public function getMd5hash() {
        return $this->md5hash;
    }

    /**
     * @param string $md5hash
     * @return void
     */
    public function setMd5hash($md5hash) {
        $this->md5hash = $md5hash;
    }

    /**
     * @return string $fileName
     */
    public function getFileName() {
        return $this->fileName;
    }

    /**
     * @param string $fileName
     * @return void
     */
    public function setFileName($fileName) {
        $this->fileName = $fileName;
    }

    /**
     * @return string $userName
     */
    public function getUserName() {
        return $this->userName;
    }

    /**
     * @param string $userName
     * @return void
     */
    public function setUserName($userName) {
        if ($userName != null) {
            $this->userName = strtolower($userName);
        } else {
            $this->userName = $userName;
        }
    }

    /**
     * @return string $fileHash
     */
    public function getFileHash() {
        return $this->fileHash;
    }

    /**
     * @param string $fileHash
     * @return void
     */
    public function setFileHash($fileHash) {
        $this->fileHash = $fileHash;
    }

    /**
     * 
     * @return string $fileName
     */
    public function __toString() {
        return $this->fileName;
    }

}

