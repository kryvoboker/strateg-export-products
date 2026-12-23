DEV_DOCKER_COMPOSE_FILE=.docker/dev/docker-compose.yml
PROD_DOCKER_COMPOSE_FILE=.docker/prod/docker-compose.yml
PART_OF_CONTAINER_NAME=dev-strateg-export-products

up-dev:
	docker compose -f $(DEV_DOCKER_COMPOSE_FILE) up -d

down-dev:
	docker compose -f $(DEV_DOCKER_COMPOSE_FILE) down

build-dev:
	docker compose -f $(DEV_DOCKER_COMPOSE_FILE) build --pull --no-cache

restart-dev: down-dev up-dev
rebuild-dev: down-dev build-dev up-dev

up-prod:
	docker compose -f $(PROD_DOCKER_COMPOSE_FILE) up -d

down-prod:
	docker compose -f $(PROD_DOCKER_COMPOSE_FILE) down

build-prod:
	docker compose -f $(PROD_DOCKER_COMPOSE_FILE) build --pull --no-cache

restart-prod: down-prod up-prod
rebuild-prod: down-prod build-prod up-prod

# nvm use reads the version from app-code/app/.nvmrc and must run in the same shell as npm.
NVM_USE=source ~/.nvm/nvm.sh && cd app-code/app && nvm use

vite:
	bash -c '$(NVM_USE) && npm run dev'

vite-build:
	bash -c '$(NVM_USE) && npm run build'

# Open a shell in the PHP-FPM container.
stpt:
	docker compose -f $(DEV_DOCKER_COMPOSE_FILE) exec $(PART_OF_CONTAINER_NAME)-php-fpm /bin/bash

branch-list:
	git branch -a --sort=-committerdate