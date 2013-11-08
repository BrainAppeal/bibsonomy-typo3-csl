<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Tx_ExtBibsonomyCsl_HelperTest
 *
 * @author sebastian
 */
class Tx_ExtBibsonomyCsl_HelperTest extends Tx_Extbase_Tests_Unit_BaseTestCase {
	
	/**
	 * @var Tx_ExtBibsonomyCsl_Helper
	 */
	protected $fixture;

	protected $settings;
	
	public function setUp() {
		$this->fixture = new Tx_ExtBibsonomyCsl_Helper();
	}

	public function tearDown() {
		unset($this->fixture);
		unset($this->settings);
	}
	
}
?>
