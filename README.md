BibSonomy/PUMA CSL
=============

[BibSonomy/PUMA CSL](https://typo3.org/extensions/repository/view/ext_bibsonomy_csl) is a TYPO3 extension to include publication lists from the social bookmarking and publication sharing systems [BibSonomy](https://www.bibsonomy.org), (academic) [PUMA](https://www.academic-puma.de) or from other sources.

Features
--------
* Display publication lists from BibSonomy/PUMA by using the [BibSonomy REST API](https://bitbucket.org/bibsonomy/bibsonomy/wiki/documentation/api/REST%20API)
* Display publications from different sources in various styles (CSL Standard)
* Display your BibSonomy/PUMA tag cloud
* Layout bibliographies or publication lists with Citation Style Language (CSL) templates. See [citationstyles.org](https://citationstyles.org/) for more information or existing citation stylesheets.
* Add and manage your own citation styles within TYPO3.

Usage
-----
Have a look at our [documentation](https://docs.typo3.org/typo3cms/extensions/ext_bibsonomy_csl/1.1.1/Manual/Index.html#introduction).

Development
-----------
This extension uses the Extbase framework and the Fluid template engine.

Before starting development of ext_bibsonomy_csl it is recommended to study the TYPO3 documentation.

Change log
----------

### Version 3.2.0 ###

* Rewritten the plugin and not rely on jquery
* More plain JavaScript and no initializing buttons after load
* Update to latest citeproc to support better affix handling
* New default citation stylesheets
* Updated backend module layout
* Entrytypes are now sorted by the BibTeX entrytype and not the converted CSL types anymore
* Updated plugin flexform layout

### Version 3.1.1 ###

* Fixing JavaScript issues with certain browsers

### Version 3.1.0 ###

* Support for TYPO3 v10+
* Implemented new PHP citeproc
* Optional citations numbers
* Display plugin version in TYPO3 backend
* Various bug fixes

### Version 3.0.0 ###

* Support for TYPO3 v9+
* Support for route enhancers in version 9
* Added instructions on how to use route enhancers for this plugin and removing cHash in URLsq
