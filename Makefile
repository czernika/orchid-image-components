export LOCAL_UID ?= $(shell id -u)
export LOCAL_GID ?= $(shell id -g)

DC_TEST := docker compose -f docker-compose.test.yml

.PHONY: test build.test

test: vendor/bin/pest
	$(DC_TEST) run --rm -T php

build.test:
	$(DC_TEST) build php
