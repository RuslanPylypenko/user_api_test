.PHONY: init up down composer-install create-user reset-db migrate unit-test

ROLE ?= user

init:
	docker compose down -v
	docker compose up -d --build --wait
	docker compose exec php composer install
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

up:
	docker compose up -d

down:
	docker compose down

composer-install:
	docker compose exec php composer install

create-user:
	docker compose exec php php bin/console app:create-user

reset-db:
	docker compose down -v
	docker compose up -d --wait
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

migrate:
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

unit-test:
	docker compose exec php php bin/phpunit
