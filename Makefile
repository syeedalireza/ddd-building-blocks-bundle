.PHONY: help install test quality docker-up docker-down docker-build clean

# Colors for output
BLUE := \033[0;34m
GREEN := \033[0;32m
NC := \033[0m # No Color

help: ## Show this help message
	@echo "$(BLUE)DDD Building Blocks Bundle - Available Commands$(NC)"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  $(GREEN)%-20s$(NC) %s\n", $$1, $$2}'

install: ## Install dependencies
	composer install

test: ## Run tests
	composer test

test-coverage: ## Run tests with coverage
	composer test-coverage

phpstan: ## Run PHPStan static analysis
	composer phpstan

psalm: ## Run Psalm static analysis
	composer psalm

cs-fix: ## Fix code style issues
	composer cs-fix

cs-check: ## Check code style
	composer cs-check

deptrac: ## Run architecture tests
	composer deptrac

infection: ## Run mutation tests
	composer infection

benchmark: ## Run performance benchmarks
	composer benchmark

quality: ## Run all quality checks
	composer quality

docker-build: ## Build Docker images
	docker-compose build

docker-up: ## Start Docker containers
	docker-compose up -d

docker-down: ## Stop Docker containers
	docker-compose down

docker-logs: ## Show Docker logs
	docker-compose logs -f

docker-shell: ## Open shell in PHP container
	docker-compose exec php sh

clean: ## Clean generated files
	rm -rf vendor/ coverage/ .phpunit.cache .phpunit.result.cache infection.log

fresh: clean install ## Fresh install (clean + install)

all: install quality ## Run install and all quality checks
