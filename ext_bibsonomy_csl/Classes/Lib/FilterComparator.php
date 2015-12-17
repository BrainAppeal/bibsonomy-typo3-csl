<?php


namespace AcademicPuma\ExtBibsonomyCsl\Lib;

use AcademicPuma\RestClient\Model;

/**
 * Short description
 *
 * @since 17.12.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
interface FilterComparator {

    public function filter(Model\Post $post);
}