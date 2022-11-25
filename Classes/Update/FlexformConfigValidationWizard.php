<?php

namespace AcademicPuma\ExtBibsonomyCsl\Update;

use AcademicPuma\ExtBibsonomyCsl\Utils\WizardUtils;
use AcademicPuma\RestClient\Util\StringUtils;
use RuntimeException;
use SimpleXMLElement;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Registry;
use TYPO3\CMS\Core\Resource\ResourceStorage;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
use TYPO3\CMS\Install\Updates\ReferenceIndexUpdatedPrerequisite;
use TYPO3\CMS\Install\Updates\RepeatableInterface;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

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
     * Number of records fetched per database query
     * Used to prevent memory overflows for huge databases
     */
    const RECORDS_PER_QUERY = 5000;

    /**
     * Table to migrate citation stylesheets from
     */
    const STYLESHEET_TABLE = "tx_extbibsonomycsl_domain_model_citationstylesheet";


    /**
     * @var ResourceStorage
     */
    protected $storage;

    /**
     * @var Registry
     */
    protected $registry;

    /**
     * @var array
     */
    protected $recordOffset = [];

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
        try {
            $storages = GeneralUtility::makeInstance(StorageRepository::class)->findAll();
            $this->storage = $storages[0];
            $this->registry = GeneralUtility::makeInstance(Registry::class);
            $this->recordOffset = $this->registry->get(self::REGISTRY_NAMESPACE, 'recordOffset', []);

            if (!isset($this->recordOffset[Flexform::TT_CONTENT])) {
                $this->recordOffset[Flexform::TT_CONTENT] = 0;
            }

            do {
                $limit = $this->recordOffset[Flexform::TT_CONTENT] . ',' . self::RECORDS_PER_QUERY;
                $records = $this->getRecordsFromTable($limit);
                foreach ($records as $record) {
                    $this->validateEntry($record);
                }
                $this->registry->set(self::REGISTRY_NAMESPACE, 'recordOffset', $this->recordOffset);
            } while (count($records) === self::RECORDS_PER_QUERY);

            $this->registry->remove(self::REGISTRY_NAMESPACE, 'recordOffset');
        } catch (\Exception $e) {
            // Silently catch db errors
            echo $e->getMessage();
            return false;
        }
        return true;
    }

    /**
     * Get records from table where the field to migrate is not empty (NOT NULL and != '')
     * and also not numeric (which means that it is migrated)
     *
     * @param int $limit Maximum number records to select
     * @return array
     * @throws RuntimeException
     */
    protected function getRecordsFromTable(int $limit): array
    {
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable(Flexform::TT_CONTENT);
        $queryBuilder->getRestrictions()
            ->removeAll()
            ->add(GeneralUtility::makeInstance(DeletedRestriction::class));
        $queryBuilder
            ->select('uid', 'pid', 'cruser_id', Flexform::LIST_TYPE, Flexform::FLEXFORM_COL)
            ->from(Flexform::TT_CONTENT)
            ->where(
                $queryBuilder->expr()->eq(Flexform::LIST_TYPE, $queryBuilder->createNamedParameter(Flexform::PUBLICATION_LIST_TYPE))
            )
            ->orWhere(
                $queryBuilder->expr()->eq(Flexform::LIST_TYPE, $queryBuilder->createNamedParameter(Flexform::TAG_CLOUD_TYPE))
            )
            ->orderBy('uid')
            ->setFirstResult($limit);
        return $queryBuilder->execute()->fetchAll();
    }

    /**
     * Validate a single entry.
     *
     * @param array $entry
     */
    protected function validateEntry(array $entry)
    {
        // sanity checks
        if (empty($entry[Flexform::FLEXFORM_COL])) {
            return;
        }

        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);

        $original = simplexml_load_string($entry[Flexform::FLEXFORM_COL]);
        $validator = new FlexformValidator();
        $validated = $validator->validate($original);


        // Validate selected citation stylesheet
        if ($entry[Flexform::LIST_TYPE] == Flexform::PUBLICATION_LIST_TYPE) {
            $legacyStylesheetId = WizardUtils::getXMLFieldValue($original, "settings.bib_stylesheet");
            $legacyStylesheet = $this->getStylesheet($legacyStylesheetId, $entry['cruser_id']);

            $validated = $validator->validateStylesheet($validated, $legacyStylesheetId, $legacyStylesheet);
        }

        if ($validated) {
            $queryBuilder = $connectionPool->getQueryBuilderForTable(Flexform::TT_CONTENT);
            $queryBuilder->update(Flexform::TT_CONTENT)
                ->set(Flexform::FLEXFORM_COL, $validated->asXML())
                ->where(
                    $queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($entry['uid'], \PDO::PARAM_INT))
                )
                ->execute();
        }
    }

    protected function getStylesheet(string $id, string $cruserId): array
    {
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable(self::STYLESHEET_TABLE);
        $queryBuilder
            ->select('uid', 'pid', 'cruser_id', 'id')
            ->from(self::STYLESHEET_TABLE)
            ->where(
                $queryBuilder->expr()->eq('id', $queryBuilder->createNamedParameter($id)),
                $queryBuilder->expr()->eq('cruser_id', $queryBuilder->createNamedParameter($cruserId, \PDO::PARAM_INT))
            )
            ->orderBy('uid');
        $result = $queryBuilder->execute()->fetchAll();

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
        return true;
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
            // The reference index needs to be up-to-date.
            ReferenceIndexUpdatedPrerequisite::class,
        ];
    }
}