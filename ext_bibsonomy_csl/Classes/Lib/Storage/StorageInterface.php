<?php
/*
 * citeproc-php is a citation and bibliography formatter based on 
 * the Citation Style Language (CSL).
 *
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

namespace AcademicPuma\ExtBibsonomyCsl\Lib\Storage;

use TYPO3\CMS\Core\SingletonInterface;

interface StorageInterface extends SingletonInterface {

	/**
	 * @param mixed $data
	 */
	public function isSerializable($data);

	/**
	 * @param string $key
	 * @param string $type
	 */
	public function read($key, $type = '');

	/**
	 * @param string $key
	 * @param mixed $data
	 * @param string $type
	 */
	public function write($key, $data, $type = '');

	/**
	 * @param string $key
	 * @param string $type
	 */
	public function remove($key, $type = '');

	/**
	 * @param string $key
	 * @param string $type
	 */
	public function has($key, $type = '');

	/**
	 * @param object $object
	 * @param string $key
	 * @param string $type
	 */
	public function storeObject($object, $key = NULL, $type = '');

	/**
	 * @param string
	 * @return mixed
	 */
	public function getObject($key, $type = '');

	/**
	 * @return object
	 */
	public function getUser();
}