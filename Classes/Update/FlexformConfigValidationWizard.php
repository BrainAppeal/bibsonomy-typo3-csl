<?php

declare(strict_types=1);

namespace AcademicPuma\ExtBibsonomyCsl\Update;

use AcademicPuma\ExtBibsonomyCsl\Utils\WizardUtils;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Registry;
use TYPO3\CMS\Core\Resource\ResourceStorage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
use TYPO3\CMS\Install\Updates\RepeatableInterface;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

#[UpgradeWizard(FlexformConfigValidationWizard::IDENTIFIER)]
class FlexformConfigValidationWizard implements UpgradeWizardInterface, RepeatableInterface
{
    /**
     * Identifier for this upgrade wizard
     */
    const IDENTIFIER = "extBibsonomyCsl_flexformConfigValidationWizard";

    /**
     * Namespace for the registry
     */
    const REGISTRY_NAMESPACE = "FlexformConfigValidationWizard";

    /**
     * Table to migrate citation stylesheets from
     */
    const STYLESHEET_TABLE = "tx_extbibsonomycsl_domain_model_citationstylesheet";

    /**
     * Table to migrate records from
     */
    const TT_CONTENT = "tt_content";

    /**
     * Table column holding the migration to be
     */
    const FLEXFORM_COL = "pi_flexform";

    /**
     * Table column holding the content type
     */
    const CTYPE_COL = "CType";

    /**
     * @var ResourceStorage
     */
    protected $storage;

    /**
     * @var Registry
     */
    protected $registry;

    /**
     * Return the identifier for this wizard
     * This should be the same string as used in the ext_localconf class registration
     *
     * @return string
     */
    public function getIdentifier(): string
    {
        return self::IDENTIFIER;
    }

    /**
     * Return the speaking name of this wizard
     *
     * @return string
     */
    public function getTitle(): string
    {
        return 'Validate flexform configurations for PUMA/BibSonomy TYPO3 plugins in the TYPO3 database.';
    }

    /**
     * Return the description for this wizard
     *
     * @return string
     */
    public function getDescription(): string
    {
        return 'This upgrade wizards validates the flexform configurations for every PUMA/BibSonomy TYPO3 plugin instance in the "tt_content" database table. If the entry fails the validation, it will be fixed accordingly. When new fields have been added, the wizard will set the current default values for the field.';
    }

    /**
     * Execute the update
     *
     * Called when a wizard reports that an update is necessary
     *
     * @return bool
     */
    public function executeUpdate(): bool
    {
        // Check, if PHP extension "Simple XML" is enabled
        if (!extension_loaded('simplexml')) {
            // echo "Simple XML is required for this upgrade wizard. Please check your PHP configuration and enable the extension.";
            return false;
        }

        try {
            $limit = 5000;
            $offset = 0;

            do {
                // A fresh query builder per iteration – reusing the same builder would
                // append the from()/where() parts on every loop pass.
                $records = $this->createMatchingQueryBuilder()
                    ->select('uid', 'pid', self::CTYPE_COL, WizardUtils::LIST_TYPE, self::FLEXFORM_COL)
                    ->orderBy('uid')
                    ->setMaxResults($limit)
                    ->setFirstResult($offset)
                    ->executeQuery()
                    ->fetchAllAssociative();
                foreach ($records as $record) {
                    $this->validateEntry($record);
                }
                $offset += $limit;
            } while (count($records) > 0);
        } catch (\Exception $e) {
            // Silently catch db errors
            // echo $e->getMessage();
            return false;
        }
        return true;
    }

    /**
     * Builds a query builder that matches every PUMA/BibSonomy plugin instance
     * in tt_content – both records already migrated to a dedicated CType and
     * legacy "list" records still carrying the plugin signature in list_type.
     *
     * Shared by executeUpdate() (adds select/order/limit) and updateNecessary()
     * (adds a count) so both use the exact same match criteria.
     */
    protected function createMatchingQueryBuilder(): QueryBuilder
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable(self::TT_CONTENT);
        $queryBuilder->getRestrictions()
            ->removeAll()
            ->add(GeneralUtility::makeInstance(DeletedRestriction::class));

        $pluginTypes = [WizardUtils::PUBLICATION_LIST_TYPE, WizardUtils::TAG_CLOUD_TYPE];
        $queryBuilder
            ->from(self::TT_CONTENT)
            ->where(
                $queryBuilder->expr()->or(
                    // Records already migrated to a dedicated CType.
                    $queryBuilder->expr()->in(
                        self::CTYPE_COL,
                        $queryBuilder->createNamedParameter($pluginTypes, Connection::PARAM_STR_ARRAY)
                    ),
                    // Legacy records still using the "list" CType + list_type subtype.
                    $queryBuilder->expr()->and(
                        $queryBuilder->expr()->eq(self::CTYPE_COL, $queryBuilder->createNamedParameter('list')),
                        $queryBuilder->expr()->in(
                            WizardUtils::LIST_TYPE,
                            $queryBuilder->createNamedParameter($pluginTypes, Connection::PARAM_STR_ARRAY)
                        )
                    )
                )
            );

        return $queryBuilder;
    }

    /**
     * Determine the effective plugin type of a tt_content record. After the
     * list_type-to-CType migration the plugin signature lives in the "CType"
     * column; before that it was stored in "list_type".
     */
    protected function resolvePluginType(array $entry): string
    {
        $cType = $entry[self::CTYPE_COL] ?? '';
        if (in_array($cType, [WizardUtils::PUBLICATION_LIST_TYPE, WizardUtils::TAG_CLOUD_TYPE], true)) {
            return $cType;
        }

        return (string)($entry[WizardUtils::LIST_TYPE] ?? '');
    }

    /**
     * Validate a single entry.
     *
     * @param array $entry
     */
    protected function validateEntry(array $entry): void
    {
        // sanity checks
        if (empty($entry[self::FLEXFORM_COL])) {
            return;
        }

        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);

        $pluginType = $this->resolvePluginType($entry);
        if ($pluginType === '') {
            return;
        }

        $original = simplexml_load_string($entry[self::FLEXFORM_COL]);
        if ($original === false) {
            return;
        }
        $validator = new FlexformValidator();
        $validated = $validator->validate($original, $pluginType);

        // Validate selected citation stylesheet
        if ($pluginType == WizardUtils::PUBLICATION_LIST_TYPE) {
            $stylesheetMode = WizardUtils::getXMLFieldValue($validated, "settings.layout.stylesheet");
            if ($stylesheetMode == "default") {
                // Validate, if stylesheet mode is default.
                // getXMLFieldValue() returns the <value> node as a SimpleXMLElement;
                // cast it to string for the id-based lookups below.
                $legacyStylesheetValue = WizardUtils::getXMLFieldValue($original, "settings.bib_stylesheet");
                $legacyStylesheetId = $legacyStylesheetValue !== null ? (string)$legacyStylesheetValue : null;
                $legacyStylesheet = $legacyStylesheetId ? $this->getStylesheet($legacyStylesheetId) : [];
                $validated = $validator->validateStylesheet($validated, $legacyStylesheetId, $legacyStylesheet);
            }
        }

        if ($validated) {
            $queryBuilder = $connectionPool->getQueryBuilderForTable(self::TT_CONTENT);
            $queryBuilder->update(self::TT_CONTENT)
                ->set(self::FLEXFORM_COL, $validated->asXML())->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($entry['uid'], Connection::PARAM_INT)))->executeStatement();
        }
    }

    protected function getStylesheet(string $id): array
    {
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable(self::STYLESHEET_TABLE);
        // Note: tt_content no longer stores the creating backend user (cruser_id was
        // removed in TYPO3 v12), so the legacy stylesheet can only be matched by its id.
        $queryBuilder
            ->select('uid', 'pid', 'cruser_id', 'id')
            ->from(self::STYLESHEET_TABLE)
            ->where(
                $queryBuilder->expr()->eq('id', $queryBuilder->createNamedParameter($id))
            )
            ->orderBy('uid');
        $result = $queryBuilder->executeQuery()->fetchAllAssociative();

        if ($result) {
            return $result[0];
        }

        return [];
    }

    /**
     * Is an update necessary?
     *
     * Is used to determine whether a wizard needs to be run.
     * Check if data for migration exists.
     *
     * @return bool Whether an update is required (TRUE) or not (FALSE)
     */
    public function updateNecessary(): bool
    {
        try {
            return (int)$this->createMatchingQueryBuilder()
                ->count('uid')
                ->executeQuery()
                ->fetchOne() > 0;
        } catch (\Exception $e) {
            // On query errors (e.g. a missing column) don't block the upgrade run.
            return false;
        }
    }

    /**
     * Returns an array of class names of prerequisite classes
     *
     * This way a wizard can define dependencies like "database up-to-date" or
     * "reference index updated"
     *
     * @return string[]
     */
    public function getPrerequisites(): array
    {
        return [
            // Ensures that the database table fields are up-to-date.
            DatabaseUpdatedPrerequisite::class,
        ];
    }
}
