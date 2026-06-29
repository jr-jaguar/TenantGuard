.PHONY: help build demo test shell

IMAGE_NAME = doc-validator
CONTAINER_NAME = doc-validator-container

help:
	@echo "Available commands:"
	@echo "  make build   - Build the Docker image"
	@echo "  make demo    - Run the integration demo script"
	@echo "  make test    - Run unit tests via PHPUnit"
	@echo "  make shell   - Enter the container's interactive shell"

build:
	docker build -t $(IMAGE_NAME) .

demo:
	docker run --rm --name $(CONTAINER_NAME) $(IMAGE_NAME) php integration_demo.php

test:
	docker run --rm --name $(CONTAINER_NAME) $(IMAGE_NAME) ./vendor/bin/phpunit tests

shell:
	docker run --rm -it --name $(CONTAINER_NAME) -v $$(pwd):/app $(IMAGE_NAME) sh
