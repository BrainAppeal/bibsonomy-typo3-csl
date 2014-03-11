BibSonomy CSL
=============

[BibSonomy CSL](http://typo3.org/extensions/repository/view/ext_bibsonomy_csl) is a TYPO3 extension to include publication lists from the social bookmarking and publication sharing systems [BibSonomy](http://www.bibsonomy.org), (academic) [PUMA](http://www.academic-puma.de) or from other sources. 

Features
--------
* Display publication lists from BibSonomy/PUMA by using the [BibSonomy REST API](https://bitbucket.org/bibsonomy/bibsonomy/wiki/documentation/api/REST%20API)
* Display publications from different sources in various styles (CSL Standard)
* Display your BibSonomy TagCloud
* Layout  bibliographies or publication lists with Citation Style Language (CSL) templates. See http://citationstyles.org/.
* Add and manage different CSL styles within TYPO3.

Usage
-----
Have a look at http://docs.typo3.org/typo3cms/extensions/ext_bibsonomy_csl/1.1.1/

Development
-----------
This extension uses the Extbase framework and the Fluid template engine.

Before starting development of ext_bibsonomy_csl it is recommended to study the TYPO3 documentation.

Change log
----------

### Version 1.3 ###

* a lot of bug fixes

#### Publication List ####
1. Added ability to provide download links in publication list of private documents attached to a publication
1. Added ability to render thumbnails in publication list of private documents attached to a publication
1. Added ability to sort publications by title, author and (entry) types of publications
1. It is possible to exclude publications with an certain tag

#### Tag Cloud ####
1. Filter certain tags with a black list
1. Display only related tags of a certain tag