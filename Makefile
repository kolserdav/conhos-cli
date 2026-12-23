PREFIX = conhos
NAMESPACE = conhos-dev
NAME = cli-dev
NAME_PROD = cli
DOCKERFILE = Dockerfile.dev
DOCKERFILE_PROD = Dockerfile
TAG = 7.0.0

deploy:
	make build
deploy-prod:
	make build-prod
build:
	docker buildx build --build-arg CACHEBUST=$(TAG) --build-context conhos-vscode=../conhos-vscode -f dockerfiles/$(DOCKERFILE) --tag $(REGISTRY_URL)/$(PREFIX)/$(NAME):latest --tag $(REGISTRY_URL)/$(PREFIX)/$(NAME):$(TAG) --output="type=registry" .
build-prod:
	make build NAME=$(NAME_PROD) DOCKERFILE=$(DOCKERFILE_PROD)
restart:
	kubectl rollout restart -n $(NAMESPACE) deploy $(NAME)
restart-prod:
	make restart NAME=$(NAME_PROD)