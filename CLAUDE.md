# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

TYPO3 CMS extension (`ext_bibsonomy_csl`) that displays publication lists from BibSonomy/PUMA academic sharing systems using Citation Style Language (CSL). Built on the Extbase MVC framework with Fluid templating. Targets TYPO3 v13.4+ and PHP 8.2+.

## Build & Development Commands

```bash
# Install dependencies (vendor goes to .Build/vendor, bin to .Build/bin)
composer install

# Run all tests
.Build/bin/phpunit -c Tests/Build/UnitTests.xml

# Run a single test file
.Build/bin/phpunit -c Tests/Build/UnitTests.xml Tests/Unit/Controller/PublicationControllerTest.php
```

There is no dedicated lint or static analysis configured in composer.json.

## Architecture

### Namespace & Autoloading

All classes live under `AcademicPuma\ExtBibsonomyCsl\` (PSR-4 mapped to `Classes/`). Tests under `AcademicPuma\ExtBibsonomyCsl\Tests\` (mapped to `Tests/`).

### Frontend Plugins (registered in ext_localconf.php)

- **PublicationList** — `PublicationController` (list, show) + `DocumentController` (show, download). Fetches publications from BibSonomy REST API, renders them with CSL stylesheets via CiteProc.
- **TagCloud** — `TagController` (list). Renders tag clouds from BibSonomy.

All frontend actions are cacheable.

### Backend Module (Configuration/Backend/Modules.php)

Registered under `system_ExtBibsonomyCsl`. Three controllers:
- `BackendController` — module index/dashboard
- `CitationStylesheetController` — full CRUD for CSL stylesheets stored in DB
- `AuthenticationController` — CRUD + OAuth 1.0a for API credentials

### Citation Rendering Pipeline

1. `ApiUtils` initializes RestClient with SSL/proxy config to fetch posts from BibSonomy API
2. `PostUtils` transforms, groups (by year), and filters posts by entry type
3. `BackendUtils` validates the CSL stylesheet XML
4. `CitationViewHelper` renders citations through `seboettg/citeproc-php`
5. `CitationUtils` applies custom formatting (authors, titles, links) post-render

### Key External Dependencies

- `academicpuma/restclient-php` — REST client for BibSonomy/PUMA API
- `seboettg/citeproc-php` — CSL citation processor (converts BibTeX data + CSL stylesheet → formatted HTML)

### FlexForm Configuration

Plugin settings are configured via FlexForms in `Configuration/FlexForms/`. The main flexform (`flexform_publicationlist.xml`) includes modular sheets from `Sheets/` (authentication, content, sorting, layout, custom, tags, about). An upgrade wizard (`FlexformConfigValidationWizard`) handles migration of flexform configs across versions.

### Domain Models

Only two persisted Extbase models:
- `Authentication` — API credentials (OAuth tokens or basic auth)
- `CitationStylesheet` — CSL XML stylesheets

Publications/posts come from the external RestClient library and are not persisted in TYPO3.

### Dependency Injection

`Configuration/Services.yaml` autowires all classes in `Classes/`. Controllers use constructor injection.

## Branch Strategy

- `master` — stable releases
- `develop-v13` — current development (TYPO3 v13)
- Historical branches: develop-v10, develop-v11, develop-v12

## Key Directories

- `Resources/Private/CSL/` — bundled citation stylesheets (APA, IEEE, Chicago, etc.)
- `Resources/Private/Language/` — XLF translation files (English + German)
- `Resources/Private/Templates/` — Fluid templates organized by controller
- `Configuration/TCA/` — Table Configuration Array definitions + overrides
- `Documentation/` — RST-format docs for TYPO3 documentation rendering
