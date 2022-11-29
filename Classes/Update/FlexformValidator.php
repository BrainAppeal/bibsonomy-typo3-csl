<?php

namespace AcademicPuma\ExtBibsonomyCsl\Update;

use AcademicPuma\ExtBibsonomyCsl\Utils\WizardUtils;
use AcademicPuma\RestClient\Util\StringUtils;
use SimpleXMLElement;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class FlexformValidator
{
    /**
     * Validate a single entry.
     *
     * @param SimpleXMLElement $entry
     * @return SimpleXMLElement|null
     */
    public function validate(SimpleXMLElement $entry): ?SimpleXMLElement
    {
        switch ($entry[Flexform::LIST_TYPE]) {
            case Flexform::PUBLICATION_LIST_TYPE:
                return  $this->validateForPublicationList($entry);
            case Flexform::TAG_CLOUD_TYPE:
                return $this->validateForTagCloud($entry);
            default:
                return null;
        }
    }

    /**
     * Validate the selected CSL stylesheet. Set the value correctly for legacy stylesheet selection
     *
     * @param SimpleXMLElement $entry
     * @param string|null $legacyStylesheetId
     * @param array|null $legacyStylesheet
     * @return SimpleXMLElement|null
     */
    public function validateStylesheet(SimpleXMLElement $entry, ?string $legacyStylesheetId, ?array $legacyStylesheet): SimpleXMLElement
    {
        if ($legacyStylesheetId) {
            $selectedStylesheet = WizardUtils::getXMLField($entry, "settings.layout.stylesheetDefault");
            if ($legacyStylesheet) {
                $selectedStylesheet->value = $legacyStylesheet["uid"];
            }

            // all legacy preset stylesheets are urls, hence we extract the file name to use for the new ID for preset stylesheets
            $fileName = $legacyStylesheetId;

            if (strrpos($fileName, "/")) {
                $fileName = substr($fileName, strrpos($fileName, "/") + 1);
            }

            if (!StringUtils::endsWith($fileName, ".csl")) {
                $fileName .= ".csl";
            }

            $selectedStylesheet->value = in_array($fileName, Flexform::PRESET_STYLESHEETS) ? $fileName : Flexform::DEFAULT_STYLESHEET;
        }

        return $entry;
    }

    public function validateForPublicationList(SimpleXMLElement $toValidate): SimpleXMLElement
    {
        $config = simplexml_load_file(__DIR__ . "/../../Resources/Private/Update/PublicationListFlexformDefault.xml");

        $this->applyValidatedConfig($toValidate, $config, WizardUtils::PUBLICATIONLIST_FIELDS);

        // Validate language code
        $langCode = WizardUtils::getXMLField($config, "settings.layout.language");
        if ($langCode && !str_contains($langCode->value, "-")) {
            $langCode->value = "en-US";
        }

        // Validate grouping key
        $groupingKey = WizardUtils::getXMLField($config, "settings.grouping.key");
        if ($groupingKey) {
            switch ($groupingKey->value) {
                case "type":
                    $groupingKey->value = "entrytype";
                    break;
                case "year_asc":
                    $groupingKey->value = "yearAsc";
                    break;
                case "year_desc":
                    $groupingKey->value = "yearDesc";
                    break;
                default:
                    break;
            }
        }

        // Validate personal author links mode
        $authorsMode = WizardUtils::getXMLField($config, "settings.custom.authorsMode");
        if ($authorsMode->value == "modal") {
            $authorsMode->value = "link";
        }

        // Validate thumbnail and document link
        $thumbnail = WizardUtils::getXMLField($config, "settings.layout.thumbnail");
        $linkDocument = WizardUtils::getXMLField($config, "settings.layout.linkDocument");
        if (!is_numeric($linkDocument->value)) {
            switch ($linkDocument->value) {
                case "nothing":
                    $thumbnail->value = "0";
                    $linkDocument->value = "0";
                    break;
                case "links":
                    $thumbnail->value = "0";
                    $linkDocument->value = "1";
                    break;
                case "thumbs-links":
                    $thumbnail->value = "1";
                    $linkDocument->value = "1";
                    break;
                case "thumbs":
                    $thumbnail->value = "1";
                    $linkDocument->value = "0";
                    break;
            }
        }

        return $config;
    }

    public function validateForTagCloud(SimpleXMLElement $toValidate): SimpleXMLElement
    {
        $config = simplexml_load_file(__DIR__ . "/../../Resources/Private/Update/TagCloudFlexformDefault.xml");

        $this->applyValidatedConfig($toValidate, $config, WizardUtils::TAGCLOUD_FIELDS);

        return $config;
    }

    protected function applyValidatedConfig(SimpleXMLElement $toValidate, SimpleXMLElement $config, array $fields): void
    {
        foreach ($fields as $field => $fieldPaths) {
            // Iterate through possible previous value paths
            foreach ($fieldPaths as $fp) {
                $hit = WizardUtils::getXMLFieldValue($toValidate, $fp);
                if ($hit) {
                    $element = WizardUtils::getXMLField($config, $field);
                    $element->value = $hit;
                    break;
                }
            }
        }

        // Validate authentication type
        $authType = WizardUtils::getXMLField($config, "settings.auth.type");
        if ($authType->value == "true" || $authType->value == "beauth") {
            $authType->value = "beauth";
        } else {
            $authType->value = "custom";
        }
    }
}