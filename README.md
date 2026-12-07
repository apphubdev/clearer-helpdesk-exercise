# Helpdesk

Clearer has launched a customer service platform for Shopify stores. It completes the intelligence and customer data available on the Clearer.io platform.

Customers raise tickets from a store's support page, store staff work them, and an AI labels each ticket with a topic. There is a dashboard, and an MCP server so merchants can use the helpdesk from their own AI assistant.

Because AI makes software development so easy, we vibe coded it. If customers report problems we ask AI to fix them.

## What we need from you

1. **Problems.** There are various problems in this codebase. Find them, explain the fix, and explain how you would prevent problems like these in the future.
2. **How we build.** Make recommendations on how an AI-assisted software development lifecycle (AISDLC) should work for the Helpdesk product.
3. **Clearer.io.** Clearer.io is an agentic platform that helps merchants run and improve their Shopify stores. For example, its Catalogue agent can improve a store's product descriptions and taxonomy. Suggest how Helpdesk could fit into Clearer.io, and what it would need technically to do so.
4. **Agents and protocols.** Merchants already reach Helpdesk from their own AI assistant over MCP. Shoppers' agents and Clearer.io's own agents will want to use it too. Agent and commerce protocols such as MCP, WebMCP, A2A, UCP and ACP each cover part of this. Tell us which you would use where in Helpdesk and Clearer.io, which you would leave alone for now, and where a plain API would be the better choice. We care more about how you decide than about how many protocols you know.
5. **Build a feature.** When a customer raises a ticket, they should get an automated answer straight away. Build it. It could be an AI-written answer to their problem, a standard reply that says when a person will pick it up, or something else: that is your call. Then tell us why you chose that approach, what your ideal version would be, and what Helpdesk would need for it that it does not have today, in features and in data.

## In this session

Use whatever tools you normally use, AI included. Talk us through what you find and what you would do first. You won't have time for everything, and choosing is part of the exercise.

You don't need to know PHP or Laravel.

## Running it

You need Docker and `make`.

```bash
make setup
```

```bash
make run
```

The app is then on http://localhost:8000. No API keys are needed: AI calls replay recorded OpenAI responses unless you set `LLM_MODE=openai` and `OPENAI_API_KEY` in `.env`. The recordings only cover topic classification. If what you build needs a live model, use your own key or ask us for a temporary one.

| What | Where |
| --- | --- |
| Store support pages | http://localhost:8000 |
| Staff login | http://localhost:8000/login |
| Staff accounts (password `password`) | `sophie@wickandwax.co.uk`, `maya@northboundcoffee.ca`, `jordan@loomandthread.com` |
| MCP over HTTP | `POST http://localhost:8000/mcp` with `Authorization: Bearer helpdesk-dev-key` |
| MCP over stdio | `make mcp` |

Other commands: `make reset` (re-seed the database), `make reclassify` (re-run topic classification on every ticket), `make shell`.

Without Docker, with PHP 8.3+ and Composer installed:

```bash
composer install && cp .env.example .env && php artisan key:generate && touch database/database.sqlite && php artisan migrate:fresh --seed && php artisan serve
```
