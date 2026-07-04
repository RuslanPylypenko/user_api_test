.PHONY: init up down composer-install create-user wait-db reset-db migrate dump-db unit-test

init:
	docker compose down -v
	docker compose up -d --build
	docker compose run --rm php wait-for-it mysql:3306 -t 30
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

wait-db:
	docker compose run --rm php wait-for-it mysql:3306 -t 30

reset-db:
	docker compose down -v
	docker compose up -d
	docker compose run --rm php wait-for-it mysql:3306 -t 30
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

migrate:
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

dump-db:
	mkdir -p var/dumps
	docker compose exec mysql sh -c 'mysqldump -uroot -p"$${MYSQL_ROOT_PASSWORD}" "$${MYSQL_DATABASE}"' > var/dumps/users_api.sql

unit-test:
	docker compose exec php php bin/phpunit
