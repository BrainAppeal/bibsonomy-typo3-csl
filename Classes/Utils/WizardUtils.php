<?php

namespace AcademicPuma\ExtBibsonomyCsl\Utils;

class WizardUtils
{
    public const PUBLICATIONLIST_FIELDS = [
        // Content selection
        "settings.content.sourceType" => ["settings.content.sourceType", "settings.bib_content_key"],
        "settings.content.sourceId" => ["settings.content.sourceId", "settings.bib_content_value"],
        "settings.content.search" => ["settings.content.search", "settings.bib_search"],
        "settings.content.tagsSelect" => ["settings.content.tagsSelect", "settings.bib_tags"],
        "settings.content.tagsUnselect" => ["settings.content.tagsUnselect", "settings.bib_unselect_tags"],
        "settings.content.conceptsSelect" => ["settings.content.conceptsSelect", "settings.bib_concepts"],
        "settings.content.conceptsUnselect" => ["settings.content.conceptsUnselect", "settings.bib_unselect_concepts"],
        "settings.content.maxCount" => ["settings.content.maxCount", "settings.bib_maxcount"],

        //  Grouping, sorting, filtering
        "settings.grouping.key" => ["settings.grouping.key", "settings.bib_grouping"],
        "settings.grouping.anchors" => ["settings.grouping.anchors", "settings.bib_display_anchors"],
        "settings.sorting.sortKey" => ["settings.sorting.sortKey", "settings.bib_sorting"],
        "settings.sorting.sortOrder" => ["settings.sorting.sortOrder", "settings.bib_sorting_order"],
        "settings.filtering.entrytypes" => ["settings.filtering.entrytypes", "settings.bib_entrytypes"],
        "settings.filtering.numericYear" => ["settings.filtering.numericYear", "settings.non_numeric_year"],
        "settings.filtering.year" => ["settings.filtering.year", "settings.bib_year_filter"],
        "settings.filtering.duplicates" => ["settings.filtering.duplicates", "settings.bib_filter_duplicates"],

        // Layout
        "settings.layout.language" => ["settings.layout.language", "settings.bib_language"],
        "settings.layout.stylesheet" => ["settings.layout.stylesheet"],
        "settings.layout.stylesheetDefault" => ["settings.layout.stylesheetDefault", "settings.bib_stylesheet"],
        "settings.layout.stylesheetName" => ["settings.layout.stylesheetName"],
        "settings.layout.stylesheetXML" => ["settings.layout.stylesheetXML", "settings.bib_ownstylesheet"],
        "settings.layout.thumbnail" => ["settings.layout.thumbnail"],
        "settings.layout.linkDocument" => ["settings.layout.linkDocument", "settings.bib_link_doc"],
        "settings.layout.linkAbstract" => ["settings.layout.linkAbstract", "settings.bib_link_abstract"],
        "settings.layout.linkBibtex" => ["settings.layout.linkBibtex", "settings.bib_link_bibtex"],
        "settings.layout.linkCsl" => ["settings.layout.linkCsl", "settings.bib_link_csl"],
        "settings.layout.linkEndnote" => ["settings.layout.linkEndnote", "settings.bib_link_endnote"],
        "settings.layout.linkUrl" => ["settings.layout.linkUrl", "settings.bib_link_url"],
        "settings.layout.linkDoi" => ["settings.layout.linkDoi", "settings.bib_link_doi"],
        "settings.layout.linkHost" => ["settings.layout.linkHost", "settings.bib_link_host"],
        "settings.layout.linkMisc" => ["settings.layout.linkMisc", "settings.bib_link_misc"],
        "settings.layout.notes" => ["settings.layout.notes", "settings.bib_show_notes"],
        "settings.layout.inlineFilter" => ["settings.layout.inlineFilter", "settings.bib_inline_filter"],
        "settings.layout.curlyBraces" => ["settings.layout.curlyBraces", "settings.curly_braces"],
        "settings.layout.treatBackslashes" => ["settings.layout.treatBackslashes", "settings.treat_backslashes"],
        "settings.layout.bibtexCleaning" => ["settings.layout.bibtexCleaning", "settings.bibtex_cleaning"],
        "settings.layout.bibtexEscape" => ["settings.layout.bibtexEscape", "settings.bibtex_escape_special"],
        "settings.layout.bibtexHtmlEncode" => ["settings.layout.bibtexHtmlEncode", "settings.bibtex_htmlencode_special"],

        // Custom
        "settings.custom.authorsMode" => ["settings.custom.authorsMode", "settings.bib_link_personal_mode"],
        "settings.custom.authorsList" => ["settings.custom.authorsList", "settings.bib_link_personal"],
        "settings.custom.css" => ["settings.custom.css", "settings.bib_css_attribute_for_list_item"],

        // Authentication
        "settings.auth.type" => ["settings.auth.type", "settings.authconfig"],
        "settings.auth.custom.host" => ["settings.auth.custom.host", "settings.bib_server"],
        "settings.auth.custom.userName" => ["settings.auth.custom.userName", "settings.bib_login_name"],
        "settings.auth.custom.apiKey" => ["settings.auth.custom.apiKey", "settings.bib_api_key"],
        "settings.auth.beauth.user" => ["settings.auth.beauth.user", "settings.authentication"],
        "settings.auth.ssl" => ["settings.auth.ssl", "settings.ssl_verify"],
        "settings.auth.sslPath" => ["settings.auth.sslPath", "settings.sslPath"],

        // About
        "settings.debug" => ["settings.debug"],
    ];

    public const TAGCLOUD_FIELDS = [
        // Content selection
        "settings.tags.sourceType" => ["settings.tags.sourceType", "settings.bib_tag_content_key"],
        "settings.tags.sourceId" => ["settings.tags.sourceId", "settings.bib_tag_content_value"],
        "settings.tags.related" => ["settings.tags.related", "settings.bib_tags"],
        "settings.tags.blacklist" => ["settings.tags.blacklist", "settings.bib_blacklist_tags"],
        "settings.tags.maxcount" => ["settings.tags.maxcount", "settings.bib_tag_maxcount"],

        // Authentication
        "settings.auth.type" => ["settings.auth.type", "settings.authconfig"],
        "settings.auth.custom.host" => ["settings.auth.custom.host", "settings.bib_server"],
        "settings.auth.custom.userName" => ["settings.auth.custom.userName", "settings.bib_login_name"],
        "settings.auth.custom.apiKey" => ["settings.auth.custom.apiKey", "settings.bib_api_key"],
        "settings.auth.beauth.user" => ["settings.auth.beauth.user", "settings.authentication"],
        "settings.auth.ssl" => ["settings.auth.ssl", "settings.ssl_verify"],
        "settings.auth.sslPath" => ["settings.auth.sslPath", "settings.sslPath"],

        // About
        "settings.debug" => ["settings.debug"],
    ];

    public static function getXMLField(\SimpleXMLElement $element, string $fieldName): ?\SimpleXMLElement
    {
        return self::getFirstElementByXPath($element, WizardUtils::getXPathForField($fieldName));
    }

    public static function getXMLFieldValue(\SimpleXMLElement $element, string $fieldName): ?\SimpleXMLElement
    {
        return self::getFirstElementByXPath($element, WizardUtils::getXPathForFieldValue($fieldName));
    }

    private static function getFirstElementByXPath(\SimpleXMLElement $element, string $path): ?\SimpleXMLElement
    {
        $field = $element->xpath($path);
        if ($field) {
            return $field[0];
        }

        return null;
    }

    private static function getXPathForField(string $fieldName): string
    {
        return "//field[@index='$fieldName']";
    }

    private static function getXPathForFieldValue(string $fieldName): string
    {
        return "//field[@index='$fieldName']/value";
    }

}