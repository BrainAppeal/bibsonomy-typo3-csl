<?php


namespace AcademicPuma\ExtBibsonomyCsl\Lib;

use AcademicPuma\RestClient\Config\Sorting;
use AcademicPuma\RestClient\Model;
use AcademicPuma\RestClient\Util\Collection\PostComparator;

/**
 * Short description
 *
 * @since 17.12.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
class PostYearComparatorAndFilter extends PostComparator implements FilterComparator {

    /**
     * @type int
     */
    protected $yearFilter;

    /**
     * @param string $sortingKey
     * @param string $sortingOrder
     * @param array $userDefinedTypeOrder
     * @param integer $yearFilter
     */
    public function __construct($sortingKey, $sortingOrder = Sorting::ORDER_ASC, $userDefinedTypeOrder = [], $yearFilter) {
        parent::__construct('year', $sortingOrder, $userDefinedTypeOrder);
        $this->yearFilter = $yearFilter;
    }

    public function filter(Model\Post $post) {
        if (!($post->getResource() instanceof Model\Bibtex)) {
            throw new \BadFunctionCallException('Resource not an instance of Bibtex', 20151217);
        }
        return $post->getResource()->getYear() === $this->yearFilter ? true : false;
    }

}