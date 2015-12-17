<?php


namespace AcademicPuma\ExtBibsonomyCsl\Lib;

use AcademicPuma\RestClient\Model\Post;
use AcademicPuma\RestClient\Model\Posts;

/**
 * Short description
 *
 * @since 17.12.15
 * @author Sebastian Böttger / boettger@cs.uni-kassel.de
 */
class PublicationFilter {

    /**
     * @param Posts $posts
     * @param FilterComparator $filterComparator
     */
    public static function filterPublicationsByYear(Posts &$posts, FilterComparator $filterComparator) {

        /** @var Post $post */
        foreach (array_keys($posts->toArray()) as $key) {
            $post = $posts[$key];
            if (!$filterComparator->filter($post)) {
                $posts->remove($key);
            }
        }
    }

    /**
     *
     * @param Posts $posts
     */
    public static function filterPublicationsByType(Posts &$posts, array $settings, $userDefinedTypeOrder) {

        if (!self::areBibtexTypes($userDefinedTypeOrder)) {
            $userDefinedTypeOrder = self::transFormUserDefinedTypeOrderToBibtex($userDefinedTypeOrder); // necessary for backward compatibility 1.5.x
        }

        $tvalidTypes = $userDefinedTypeOrder;
        $filteredPublications = [];
        for ($i = 0; $i < count($posts); ++$i) {

            $entrytype = $posts[$i]->getResource()->getEntrytype();

            $type = PublicationTypeUtils::getTypeOfType($entrytype);

            if (in_array($type, $tvalidTypes)) {
                $filteredPublications[$type][] = $posts[$i];
            }
        }

        $posts->replace([]);
        foreach (array_keys($filteredPublications) as $group) {
            $subList = new Posts($filteredPublications[$group]);
            $subList->sort($settings['bib_sorting'], $settings['bib_sorting_order']);
            $posts->add($group, $subList);
        }
    }

    private static function areBibtexTypes($types) {
        foreach ($types as $type) {
            if (!PublicationTypeUtils::isBibTexType($type)) {
                return false;
            }
        }
        return true;
    }



    private function transFormUserDefinedTypeOrderToBibtex($userDefinedTypeOrder) {

        $newUserDefinedTypeOrder = [];
        $map = new EntrytypeCSLTypeMap();
        foreach ($userDefinedTypeOrder as $cslType) {
            $newUserDefinedTypeOrder[] = $map->getEntrytype($cslType);
        }
        return $newUserDefinedTypeOrder;

    }
}