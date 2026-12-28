# Changelog

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow
[Semantic Versioning](https://semver.org/).

## [1.0.0] - Unreleased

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
