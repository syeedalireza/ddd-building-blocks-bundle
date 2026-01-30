# Contributing to DDD Building Blocks Bundle

Thank you for considering contributing to this project! This document outlines the process and guidelines for contributing.

## 🤝 How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check existing issues. When creating a bug report, include:

- **Clear title and description**
- **Steps to reproduce** the behavior
- **Expected behavior**
- **Actual behavior**
- **PHP version** and environment details
- **Code samples** if applicable

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion:

- **Use a clear and descriptive title**
- **Provide detailed description** of the suggested enhancement
- **Explain why this enhancement would be useful**
- **List examples** of how it would be used

### Pull Requests

1. **Fork the repository** and create your branch from `main`
2. **Make your changes** following our coding standards
3. **Add tests** for any new functionality
4. **Ensure all tests pass** (`composer test`)
5. **Run static analysis** (`composer phpstan` and `composer psalm`)
6. **Run code style checks** (`composer cs-fix`)
7. **Update documentation** if needed
8. **Commit with clear messages** following Conventional Commits
9. **Submit the pull request**

## 📋 Development Setup

```bash
# Clone your fork
git clone https://github.com/YOUR_USERNAME/ddd-building-blocks-bundle.git
cd ddd-building-blocks-bundle

# Install dependencies
composer install

# Start Docker environment
docker-compose up -d

# Run tests
composer test
```

## 🎨 Coding Standards

This project follows:

- **PSR-12** coding style
- **PHPStan Level 9** static analysis
- **Psalm strict mode**
- **SOLID principles**
- **Clean Architecture**

### PHP CS Fixer

```bash
# Check code style
composer cs-check

# Fix code style
composer cs-fix
```

### Static Analysis

```bash
# PHPStan
composer phpstan

# Psalm
composer psalm
```

## 🧪 Testing Requirements

- **Unit tests** for all new functionality
- **Integration tests** where applicable
- **Minimum 90% code coverage**
- **Mutation testing score** above 90% MSI

```bash
# Run tests
composer test

# Run with coverage
composer test-coverage

# Run mutation tests
composer infection
```

## 📝 Commit Message Format

We follow [Conventional Commits](https://www.conventionalcommits.org/):

```
<type>(<scope>): <subject>

<body>

<footer>
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, etc.)
- `refactor`: Code refactoring
- `test`: Adding or updating tests
- `chore`: Maintenance tasks

**Examples:**
```
feat(value-object): add EmailValueObject implementation

fix(aggregate): resolve domain event duplication issue

docs(readme): update installation instructions
```

## 🏗️ Architecture Guidelines

### Value Objects
- Must be **immutable**
- Include **validation** in constructor
- Implement **equality comparison**
- Provide **clear error messages**

### Aggregates
- Enforce **invariants**
- Record **domain events**
- Protect **internal state**
- Provide **clear public API**

### Specifications
- Keep them **composable**
- Make them **reusable**
- Ensure **single responsibility**

## 📚 Documentation

- Update **README.md** for user-facing changes
- Add **PHPDoc** comments for all public methods
- Create/update **docs/** files for significant features
- Include **code examples** where helpful

## 🔒 Security

If you discover a security vulnerability, please email alireza.aminzadeh@hotmail.com instead of using the issue tracker.

## 📄 License

By contributing, you agree that your contributions will be licensed under the MIT License.

## ❓ Questions?

Feel free to open an issue with the `question` label or contact the maintainer at alireza.aminzadeh@hotmail.com.

---

Thank you for contributing! 🎉
