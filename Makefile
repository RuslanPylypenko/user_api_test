.PHONY: init up down migrate unit-test

init: up migrate

up:
	docker compose up -d

down:
	docker compose down

migrate:
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

unit-test:
	docker compose exec php php bin/phpunit
