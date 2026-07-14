args = $(filter-out $@,$(MAKECMDGOALS))
docker := docker compose run --rm -q -u $(shell id -u):$(shell id -g)
phpunit := vendor/bin/phpunit --colors=always

.PHONY: tests
tests:
	$(docker) php $(phpunit)

.PHONY: version
version:
	$(docker) php --version

.PHONY: composer
composer:
	$(docker) composer $(args)

%:
	@:
