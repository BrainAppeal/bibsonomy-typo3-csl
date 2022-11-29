<?php

namespace AcademicPuma\ExtBibsonomyCsl\Tests\Unit\Update;

use AcademicPuma\ExtBibsonomyCsl\Update\FlexformValidator;
use AcademicPuma\ExtBibsonomyCsl\Utils\WizardUtils;
use SimpleXMLElement;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class FlexformValidatorTest extends UnitTestCase
{
    const FLEXFORM_PUBLICATION_LIST_PATH = __DIR__ . "/../../resources/flexforms/publication-list/";
    const FLEXFORM_PUBLICATION_LIST_EXPECTED_PATH = __DIR__ . "/../../resources/flexforms/publication-list/valid/";
    const FLEXFORM_TAG_CLOUD_PATH = __DIR__ . "/../../resources/flexforms/tag-cloud/";
    const FLEXFORM_TAG_CLOUD_EXPECTED_PATH = __DIR__ . "/../../resources/flexforms/tag-cloud/valid/";

    public function flexformPublicationListProvider(): array
    {
        return [
            [simplexml_load_string(file_get_contents(self::FLEXFORM_PUBLICATION_LIST_PATH . "pl_geissler.xml")),
                file_get_contents(self::FLEXFORM_PUBLICATION_LIST_EXPECTED_PATH . "pl_geissler-valid.xml")],
            [simplexml_load_string(file_get_contents(self::FLEXFORM_PUBLICATION_LIST_PATH . "pl_sek.xml")),
                file_get_contents(self::FLEXFORM_PUBLICATION_LIST_EXPECTED_PATH . "pl_sek-valid.xml")],
            [simplexml_load_string(file_get_contents(self::FLEXFORM_PUBLICATION_LIST_PATH . "pl_wachsmuth.xml")),
                file_get_contents(self::FLEXFORM_PUBLICATION_LIST_EXPECTED_PATH . "pl_wachsmuth-valid.xml")]
        ];
    }

    public function flexformTagCloudProvider(): array
    {
        return [
            // [simplexml_load_string(file_get_contents(self::FLEXFORM_TAG_CLOUD_PATH . "pl_wachsmuth.xml")),
                // file_get_contents(self::FLEXFORM_TAG_CLOUD_EXPECTED_PATH . "pl_wachsmuth-valid.xml")]
        ];
    }

    /**
     * @test
     * @dataProvider flexformPublicationListProvider
     * @param SimpleXMLElement $config
     * @param string $expected
     * @return void
     */
    public function textFlexformValidationPublicationList(SimpleXMLElement $config, string $expected): void
    {
        $validator = new FlexformValidator();
        $result = $validator->getValidatedConfigForPublicationList($config);

        // Validate the legacy stylesheet selection
        $legacyStylesheetId = WizardUtils::getXMLFieldValue($config, "settings.bib_stylesheet");
        $result = $validator->validateStylesheet($result, $legacyStylesheetId, []);
        $result = $result->asXML();

        // Assert validated flexform
        $this->assertFlexformEquals($expected, $result);
    }

    /**
     * @test
     * @dataProvider flexformTagCloudProvider
     * @param SimpleXMLElement $config
     * @param string $expected
     * @return void
     */
    public function textFlexformValidationTagCloud(SimpleXMLElement $config, string $expected): void
    {
        $validator = new FlexformValidator();
        $result = $validator->getValidatedConfigForTagCloud($config)->asXML();

        // Assert validated flexform
        $this->assertFlexformEquals($expected, $result);
    }

    /**
     * Assert the expected and actual validated flexform configuration as string with all whitespaces removed.
     * Due to the flexform containing nested XML (stylesheets) and CSS, the standard XML assertions from PHPUnit don't work.
     *
     * @param string $expected
     * @param string $actual
     * @return void
     */
    private function assertFlexformEquals(string $expected, string $actual): void
    {
        $expected_no_whitespace = preg_replace('/\s+/', '', $expected);
        $actual_no_whitespace = preg_replace('/\s+/', '', $actual);
        $this->assertEquals($expected_no_whitespace, $actual_no_whitespace);
    }
}