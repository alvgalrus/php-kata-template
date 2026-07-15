args = $(filter-out $@,$(MAKECMDGOALS))
docker := docker compose run --rm -q -u $(shell id -u):$(shell id -g)
phpunit := vendor/bin/phpunit --colors=always

.PHONY: tests
tests:
	$(docker) php $(phpunit)

.PHONY: demo
demo:
	$(docker) php php /app/demo.php

.PHONY: version
version:
	$(docker) php --version

.PHONY: composer
composer:
	$(docker) composer $(args)

%:
	@:
