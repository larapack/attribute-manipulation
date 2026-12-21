# Changelog

All notable changes to `larapack/attribute-manipulation` are documented in this file.

## [1.1.0] - Unreleased

### Added
- Support for Laravel 6 – 13 and PHP 7.2 – 8.5.
- Test suite and GitHub Actions CI for every supported Laravel version.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

### Fixed
- A model that extends another model using these traits no longer runs every manipulator twice (which, for example, encrypted values twice). Manipulators are now stored per model class.
- Booting a model again (test suites do this between tests) no longer adds every manipulator a second time.
- `setAttribute()` and `setOriginalAttribute()` now return what Eloquent returns, so they can be chained.

### Changed
- The class now lives in `src/Manipulateable.php` with a standard PSR-4 autoloader. The namespace is unchanged.

## [1.0.0] - 2015-11-30

- Initial release.
