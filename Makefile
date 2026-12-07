.PHONY: setup run mcp reset reclassify shell

setup: ## Build the container, install dependencies and seed the database
	docker compose build
	docker compose run --rm app composer install --no-interaction
	docker compose run --rm app sh -c "[ -f .env ] || cp .env.example .env; php artisan key:generate --force; touch database/database.sqlite; php artisan migrate:fresh --seed --force"

run: ## Start the app on http://localhost:8000
	docker compose up app

mcp: ## Start the MCP server over stdio (for local MCP clients)
	docker compose run --rm -T app php artisan mcp:start helpdesk

reset: ## Wipe and re-seed the database
	docker compose run --rm app php artisan migrate:fresh --seed --force

reclassify: ## Re-run AI topic classification on every ticket
	docker compose run --rm app php artisan tickets:reclassify

shell: ## Open a shell in the app container
	docker compose run --rm app bash
