<?php

/*                                                                      *
 *                                        *
 *  This script is part of the TYPO3 project. The TYPO3 project is      *
 *  free software; you can redistribute it and/or modify                *
 *  it under the terms of the GNU General Public License as published   *
 *  by the Free Software Foundation; either version 2 of the License,   *
 *  or (at your option) any later version.                              *
 *                                                                      *
 *  The GNU General Public License can be found at                      *
 *  http://www.gnu.org/copyleft/gpl.html.                               *
 *                                                                      *
 *  This script is distributed in the hope that it will be useful,      *
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of      *
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the       *
 *  GNU General Public License for more details.                        *
 *                                                                      *
 *  This copyright notice MUST APPEAR in all copies of the script!      *
 *                                                                      */

namespace AcademicPuma\ExtBibsonomyCsl\Domain\Exception;

/**
 *
 * Abstract exception class for all domain errors that might occur in this extension.
 *
 * 
 */

abstract class AbstractException extends \TYPO3\CMS\Extbase\Exception { 
    
    public function debug() {

        error_log('Exception in File '.$this->getFile().' on line ' . $this->getLine() . ' with error code ' . $this->getCode());
        error_log($this->getMessage());
    }
    
}
