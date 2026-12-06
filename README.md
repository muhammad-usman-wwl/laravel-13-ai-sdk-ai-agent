# ReplyPilot — an AI support inbox inside Laravel 13

One small Laravel app whose support inbox drafts its own replies,
built with the **Laravel AI SDK** (`laravel/ai`).

| Piece | What it does |
|---|---|
| `SupportAgent` (app/Ai/Agents) | An SDK agent with instructions + a structured output schema |
| Structured output | sentiment (positive/neutral/negative), priority (low/medium/high), reply |
| `DraftController` | Validates the form, prompts the agent, saves the result |
| `drafts` table (SQLite) | Every AI draft kept as a database row |
| `inbox.blade.php` | One Blade page: form, latest draft card, drafts list |

## The provider rule this build follows

- Hosted providers (OpenAI, Anthropic, Gemini) need **paid API keys**.
- This build runs the SDK against **Ollama** — a free model on this
  machine (`qwen2.5:3b`) — via the `ollama` provider in
  `config/ai.php`. The application code never mentions Ollama.
- Going to production = change the default provider in
  `config/ai.php` and add that provider's key to `.env`. Nothing else.
