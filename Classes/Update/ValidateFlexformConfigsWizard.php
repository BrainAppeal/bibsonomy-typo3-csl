<?php

namespace AcademicPuma\ExtBibsonomyCsl\Update;

use AcademicPuma\ExtBibsonomyCsl\Utils\WizardUtils;
use AcademicPuma\RestClient\Util\StringUtils;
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

class ValidateFlexformConfigsWizard implements UpgradeWizardInterface, RepeatableInterface
{
    /**
     * Identifier for this upgrade wizard
     */
    const IDENTIFIER = "extBibsonomyCsl_validateFlexformConfigsWizard";

    /**
     * Namespace for the registry
     */
    const REGISTRY_NAMESPACE = "ValidateFlexformConfigsWizard";

    /**
     * Number of records fetched per database query
     * Used to prevent memory overflows for huge databases
     */
    const RECORDS_PER_QUERY = 5000;

    /**
     * Table to migrate records from
     */
    const TT_CONTENT = "tt_content";

    /**
     * Table to migrate citation stylesheets from
     */
    const STYLESHEET_TABLE = "tx_extbibsonomycsl_domain_model_citationstylesheet";

    /**
     * Table column containing the list type
     */
    const LIST_TYPE = "list_type";

    /**
     * List type for publication list plugin instances
     */
    const PUBLICATION_LIST_TYPE = "extbibsonomycsl_publicationlist";

    /**
     * List type for tag cloud plugin instances
     */
    const TAG_CLOUD_TYPE = "extbibsonomycsl_tagcloud";

    /**
     * Table column holding the migration to be
     */
    const FLEXFORM_COL = "pi_flexform";

    /**
     * Default citation stylesheet name to fall back to
     */
    const DEFAULT_STYLESHEET = "everyAware.csl";

    /**
     * List of all preset citation stylesheet of the plugin
     */
    const PRESET_STYLESHEETS = [
        "apa.csl",
        "chicago-library-list.csl",
        "din-1505-2.csl",
        "everyAware.csl",
        "harvard-limerick.csl",
        "ieee.csl",
        "modern-humanities-research-association.csl",
        "modern-language-association.csl",
        "nature.csl",
        "springer-lecture-notes-in-computer-science.csl",
    ];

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

            if (!isset($this->recordOffset[self::TT_CONTENT])) {
                $this->recordOffset[self::TT_CONTENT] = 0;
            }

            do {
                $limit = $this->recordOffset[self::TT_CONTENT] . ',' . self::RECORDS_PER_QUERY;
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
     * @throws \RuntimeException
     */
    protected function getRecordsFromTable(int $limit): array
    {
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable(self::TT_CONTENT);
        $queryBuilder->getRestrictions()
            ->removeAll()
            ->add(GeneralUtility::makeInstance(DeletedRestriction::class));
        $queryBuilder
            ->select('uid', 'pid', 'cruser_id', self::LIST_TYPE, self::FLEXFORM_COL)
            ->from(self::TT_CONTENT)
            ->where(
                $queryBuilder->expr()->eq(self::LIST_TYPE, $queryBuilder->createNamedParameter(self::PUBLICATION_LIST_TYPE))
            )
            ->orWhere(
                $queryBuilder->expr()->eq(self::LIST_TYPE, $queryBuilder->createNamedParameter(self::TAG_CLOUD_TYPE))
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
        if (empty($entry[self::FLEXFORM_COL])) {
            return;
        }

        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);

        $original = simplexml_load_string($entry[self::FLEXFORM_COL]);
        $validated = null;

        switch ($entry[self::LIST_TYPE]) {
            case self::PUBLICATION_LIST_TYPE:
                $validated = $this->getValidatedConfigForPublicationList($original, $entry['cruser_id']);
                break;
            case self::TAG_CLOUD_TYPE:
                $validated = $this->getValidatedConfigForTagCloud($original);
                break;
            default:
                break;
        }

        if ($validated) {
            $queryBuilder = $connectionPool->getQueryBuilderForTable(self::TT_CONTENT);
            $queryBuilder->update(self::TT_CONTENT)
                ->set(self::FLEXFORM_COL, $validated->asXML())
                ->where(
                    $queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($entry['uid'], \PDO::PARAM_INT))
                )
                ->execute();
        }
    }

    public function getValidatedConfigForPublicationList(SimpleXMLElement $toValidate, string $cruserId): SimpleXMLElement
    {
        $config = simplexml_load_file(__DIR__ . "/../../Resources/Private/Update/PublicationListFlexformDefault.xml");

        $this->applyValidatedConfig($toValidate, $config, WizardUtils::PUBLICATIONLIST_FIELDS);

        // Validate language code
        $langCode = $config->xpath(WizardUtils::getXPathForField("settings.layout.language"));
        if ($langCode && !str_contains($langCode[0]->value, "-")) {
            $langCode[0]->value = "en-US";
        }

        // Validate grouping key
        $groupingKey = $config->xpath(WizardUtils::getXPathForField("settings.grouping.key"));
        if ($groupingKey && $groupingKey[0]->value == "type") {
            $groupingKey[0]->value = "entrytype";
        }

        // Validate personal author links mode
        $thumbnail = $config->xpath(WizardUtils::getXPathForField("settings.layout.thumbnail"));
        $linkDocument = $config->xpath(WizardUtils::getXPathForField("settings.layout.linkDocument"));
        if (!is_numeric($linkDocument[0]->value)) {
            switch ($linkDocument[0]->value) {
                case "nothing":
                    $thumbnail[0]->value = "0";
                    $linkDocument[0]->value = "0";
                    break;
                case "links":
                    $thumbnail[0]->value = "0";
                    $linkDocument[0]->value = "1";
                    break;
                case "thumbs-links":
                    $thumbnail[0]->value = "1";
                    $linkDocument[0]->value = "1";
                    break;
                case "thumbs":
                    $thumbnail[0]->value = "1";
                    $linkDocument[0]->value = "0";
                    break;
            }
        }

        // Validate thumbnail and document link
        $authorsMode = $config->xpath(WizardUtils::getXPathForField("settings.custom.authorsMode"));

        // Validate selected citation stylesheet
        $legacyStylesheetId = $toValidate->xpath(WizardUtils::getXPathForFieldValue("settings.bib_stylesheet"));
        $selectedStylesheet = $config->xpath(WizardUtils::getXPathForField("settings.layout.stylesheetDefault"));
        if ($legacyStylesheetId) {
            $userStylesheet = $this->getStylesheet($legacyStylesheetId[0], $cruserId);
            if ($userStylesheet) {
                $selectedStylesheet[0]->value = $userStylesheet["uid"];
            }

            // all legacy preset stylesheets are urls, hence we extract the file name to use for the new ID for preset stylesheets
            $fileName = $legacyStylesheetId[0];

            if (strrpos($fileName, "/")) {
                $fileName = substr($fileName, strrpos($fileName, "/") + 1);
            }

            if (!StringUtils::endsWith($fileName, ".csl")) {
                $fileName .= ".csl";
            }

            $selectedStylesheet[0]->value = in_array($fileName, self::PRESET_STYLESHEETS) ? $fileName : self::DEFAULT_STYLESHEET;
        }

        return $config;
    }

    public function getValidatedConfigForTagCloud(SimpleXMLElement $toValidate): SimpleXMLElement
    {
        $config = simplexml_load_file(__DIR__ . "/../../Resources/Private/Update/TagCloudFlexformDefault.xml");

        $this->applyValidatedConfig($toValidate, $config, WizardUtils::TAGCLOUD_FIELDS);

        return $config;
    }

    public function applyValidatedConfig(SimpleXMLElement $toValidate, SimpleXMLElement $config, array $fields): void
    {
        foreach ($fields as $field => $fieldPaths) {
            // Iterate through possible previous value paths
            foreach ($fieldPaths as $fp) {
                $hits = $toValidate->xpath(WizardUtils::getXPathForFieldValue($fp));
                if ($hits) {
                    $element = $config->xpath(WizardUtils::getXPathForField($field));
                    $element[0]->value = $hits[0];
                    break;
                }
            }
        }

        // Validate authentication type
        $authType = $config->xpath(WizardUtils::getXPathForField("settings.auth.type"));
        if ($authType[0]->value == "true" || $authType[0]->value == "beauth") {
            $authType[0]->value = "beauth";
        } else {
            $authType[0]->value = "custom";
        }
    }

    public function getStylesheet(string $id, string $cruserId): array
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