# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Initial release
- Value Object base classes (StringValueObject, NumericValueObject, AbstractValueObject)
- Aggregate Root implementation with domain event tracking
- Entity ID base class with UUID support
- Domain Event interface and dispatcher
- Specification pattern with composable operations (AND, OR, NOT)
- Repository interface contracts
- Collection helpers for domain operations
- Comprehensive test suite (90%+ coverage)
- PHPStan Level 9 compliance
- Psalm strict mode compliance
- Complete documentation
- Docker development environment
- GitHub Actions CI/CD pipeline

## [1.0.0] - TBD

Initial stable release.

### Security
- Input validation for all value objects
- Type safety with PHP 8.2+ features
- Immutability by default

[Unreleased]: https://github.com/syeedalireza/ddd-building-blocks-bundle/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/syeedalireza/ddd-building-blocks-bundle/releases/tag/v1.0.0
