.PHONY: clear all build tests examples

all: build lint format tests examples

build:
	docker compose build --no-cache

tests:
	docker compose run --rm php vendor/bin/pest --coverage --coverage-html=build/coverage --min=95


examples:

# Statyczna analiza (tylko raportowanie błędów)
lint:
	docker compose run --rm php vendor/bin/phpcs
	docker compose run --rm php vendor/bin/phpstan analyze

# Automatyczne naprawianie formatowania do PSR-12
format:
	docker compose run --rm php vendor/bin/phpcbf

