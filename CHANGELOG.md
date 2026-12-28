# Changelog

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow
[Semantic Versioning](https://semver.org/).

## [1.1.0] - Unreleased

Nothing of 1.0 changes: pages print the same as before until you ask for the new tags.

### Added

- Tags of the `<head>` from any recipe with `$recipe->meta()`, or by hand with `StructuredData::meta()`: title,
  description, canonical, robots, hreflang, Open Graph and Twitter cards, with `name()`, `property()` and `link()` for
  the others.
- `meta()->validate()` for addresses, language codes and missing tags, and the assertions `assertValidMeta()`,
  `assertMetaTag()` and `assertNoMetaTag()`.
- Laravel: `StructuredData::meta()` for the tags of the page, the `@metaTags` directive, and the `meta` key of the
  configuration for the values of the whole site. A configuration published with 1.0 works without that key.
- `meta()->toArray()`, for Inertia and for front ends that read an API.
- Documentation: guides about meta tags, separate front ends and AI assistants, components for Inertia in Vue and React
  run with server-side rendering, and the comparison with `artesaos/seotools`.
- The documentation in Markdown, with `llms.txt` and `llms-full.txt`, in English and Portuguese.

### Fixed

- Documentation: with `wire:navigate`, Livewire keeps the structured data of the previous page when it is in the
  `<head>`. The guide now says so and where to put it.

## [1.0.0] - 2026-12-28

A new package under the same name. The classes of 0.x were removed: see [UPGRADE.md](UPGRADE.md).

### Added

- Every type, property and enumeration of schema.org 30.1, generated from the vocabulary.
- 39 recipes for common pages, filled in by methods, by an array or by an object with the contract of the recipe.
- Validation against Google's rules, with errors, warnings and notices, and the source page of each rule.
- Reading and validation of JSON-LD from any HTML page or JSON text.
- Graphs with `@id`, merging of nodes and references.
- Laravel 12 and 13: facade, `@structuredData` directive, configuration, validation modes and the
  `structured-data:validate` command.
- Assertions for PHPUnit and Pest.
- Output that is safe inside a script element, with support for Content Security Policy nonces.
- Documentation site in English and Portuguese.

### Changed

- PHP 8.3 is the minimum version.

### Removed

- `WebPage`, `BlogPosting` and the abstract `Schema` class of 0.x.

## [0.1.0]

The last state of the first version, tagged for projects that used `dev-master`.
