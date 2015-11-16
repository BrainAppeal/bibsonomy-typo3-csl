<?php

namespace AcademicPuma\ExtBibsonomyCsl\Log\Writer;

use TYPO3\CMS\Core\Log\Writer\FileWriter;

/**
 * Short description
 *
 * @since 16.11.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
class ExtBibSonomyCslFileWriter extends FileWriter {


    /**
     * Default log file path
     *
     * @var string
     */
    protected $defaultLogFile = 'typo3temp/logs/extbibsonomycsl.error.log';

    public function __construct(array $options = array()) {
        // the parent constructor reads $options and sets them
        parent::__construct($options);
    }

    /**
     * Destructor, closes the log file handle
     */
    public function __destruct() {
        parent::__destruct();
    }


}