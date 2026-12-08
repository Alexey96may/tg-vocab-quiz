# Contributing to tg-vocab-quiz

Thank you for your interest in contributing to **tg-vocab-quiz**.

This project is built as a lightweight PHP Telegram webhook bot with **no framework** and **no third-party Telegram SDKs** — incoming webhook JSON and outgoing Telegram Bot API requests are handled directly by the codebase, with Composer used for PSR-4 autoloading (`App\`, `Tests\`) and PHPUnit for tests.

Before starting large changes, check [ROADMAP.md](ROADMAP.md) to see planned milestones and architectural direction.

---

## Core Design Principles

- **Keep Dependencies Minimal:** Avoid pulling in heavy frameworks or bloated bot wrappers when plain PHP extensions (`fileinfo`, `intl`, `json`, `mbstring`, `curl`) and focused classes do the job cleanly.
- **Avoid Hardcoding a Single Language in Core Logic:** Put language-specific prompts, triggers, and vocabulary datasets into language packs/configuration rather than scattering them across core game or routing classes.
- **Respect Chat & Runtime Boundaries:** Do not commit runtime state (`temp/`), logs (`logs/`), `.env` secrets, or local vendor/IDE artifacts.
- **Write Clear, Typed PHP:** Keep property types, PHPDoc/class documentation, custom exceptions, and reusable helpers/traits consistent with the rest of the codebase.

---

## Key Code & Project Layout

- `composer.json` — PSR-4 autoloading (`app/`, `tests/`), PHP extensions, and PHPUnit test script.
- `app/` — Core application classes, answer/update handlers, logging, and messaging helpers.
- `tests/` — PHPUnit unit and integration tests (`composer test`).
- `docs/` — Architecture notes, payload examples, and contributor/setup guides.
- `ROADMAP.md` — Planned versions, language decoupling, storage trade-offs, and feature roadmap.

---

## How to Contribute

1. **Fork and create a branch** from `main` (for example, `feat/language-pack-config` or `feat/poll-update-handler`).
2. **Make focused changes** and keep commits small and easy to review.
3. **Run the test suite** before opening a Pull Request:
    ```bash
    composer test
    ```
4. Describe your changes clearly in the PR: what problem it solves, how Telegram updates or data files are affected, and any new configuration options or tests added.

---

## Reporting Bugs or Suggesting Ideas

Bug reports: Include PHP version, web server setup (for example, Nginx + PHP-FPM), sanitized webhook payload example (with personal IDs/tokens removed), and relevant log entries.

Feature & language pack ideas: Open an issue explaining the use case and how it fits the minimal-dependency, multi-language direction in [ROADMAP.md](ROADMAP.md).
