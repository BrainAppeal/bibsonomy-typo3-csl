<?php

declare(strict_types=1);

namespace AcademicPuma\ExtBibsonomyCsl\Update;

use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate;

/**
 * Migrate the PUMA/BibSonomy plugins from the deprecated "list_type" plugin
 * sub types to dedicated content types (CType).
 *
 * @see https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/13.4/Deprecation-105076-PluginContentElementAndPluginSubTypes.html
 */
#[UpgradeWizard('extBibsonomyCsl_listTypeToCTypeUpdate')]
final class ListTypeToCTypeUpdate extends AbstractListTypeToCTypeUpdate
{
    /**
     * @return array<string, string>
     */
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'extbibsonomycsl_publicationlist' => 'extbibsonomycsl_publicationlist',
            'extbibsonomycsl_tagcloud' => 'extbibsonomycsl_tagcloud',
        ];
    }

    public function getTitle(): string
    {
        return 'Migrate PUMA/BibSonomy CSL plugins to content elements (CType).';
    }

    public function getDescription(): string
    {
        return 'The "Publication List" and "Tag Cloud" plugins are now registered as '
            . 'dedicated content elements (CType) instead of the deprecated "list_type" '
            . 'plugin sub type. This wizard migrates existing tt_content records and '
            . 'backend user group permissions accordingly.';
    }
}
