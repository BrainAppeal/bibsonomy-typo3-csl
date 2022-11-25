<?php

namespace AcademicPuma\ExtBibsonomyCsl\Update;

class Flexform
{
    /**
     * Table to migrate records from
     */
    const TT_CONTENT = "tt_content";

    /**
     * Table column containing the list type
     */
    const LIST_TYPE = "list_type";

    /**
     * Table column holding the migration to be
     */
    const FLEXFORM_COL = "pi_flexform";

    /**
     * List type for publication list plugin instances
     */
    const PUBLICATION_LIST_TYPE = "extbibsonomycsl_publicationlist";

    /**
     * List type for tag cloud plugin instances
     */
    const TAG_CLOUD_TYPE = "extbibsonomycsl_tagcloud";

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

}