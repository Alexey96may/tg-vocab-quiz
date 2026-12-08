# tg-vocab-quiz

[![PHP Version](https://img.shields.io/badge/php-%3E%3D8.2-777BB4?logo=php&logoColor=white)](composer.json)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Tests](https://github.com/Alexey96may/tg-vocab-quiz/actions/workflows/tests.yml/badge.svg)](https://github.com/Alexey96may/tg-vocab-quiz/actions/workflows/tests.yml)

![tg-vocab-quiz preview](docs/banner.jpeg)

A lightweight, framework-free PHP Telegram bot for learning foreign vocabulary through chat quiz games. Built without third-party Telegram libraries or heavy frameworks — webhook payloads and Bot API requests are handled directly in PHP, with Composer for PSR-4 autoloading and PHPUnit for testing.

> **Current language pack:** Greek ↔ Russian (live examples: [@aGreekBot](https://t.me/aGreekBot) in private chat and [aGreek_translBot_intoRus](https://t.me/aGreek_translBot_intoRus) in group mode).  
> Core quiz mechanics and webhook handling are being decoupled from hardcoded language strings so new language packs can be added cleanly.

## Documentation & Planning

- [ROADMAP.md](ROADMAP.md) — Upcoming versions, decoupling languages, file vs. database storage plans, and planned Telegram update/media features.
- [CONTRIBUTING.md](CONTRIBUTING.md) — Coding conventions, minimal-dependency principles, and PR workflow.

---

## Links & Live Demo

- **Bot in Telegram:** [@aGreekBot](https://t.me/aGreekBot) — private chat (Greek ↔ Russian).
- **Group chat (Russian → Greek mode):** [aGreek_translBot_intoRus](https://t.me/aGreek_translBot_intoRus) — join and try the game in a group setting.

---

Built with **pure PHP** (no framework), using **Composer** only for PSR-4 autoloading and PHPUnit for tests. It runs as a **Telegram webhook** — Telegram sends updates to a public HTTPS endpoint, and the bot responds via the Telegram Bot API.

---

## Features

- **Quiz game** — the bot prompts a word and the user replies with the translation.
- **Two game modes** — currently `toRus` (Greek → Russian) and `toGreek` (Russian → Greek), switchable with `/game_change`.
- **Commands**
    - `/start_game` — start or restart the game with a new question.
    - `/game_hint` — get an etymology hint for the current word.
    - `/game_options` — get 4 multiple-choice answers.
    - `/game_dictionary` (or the word «словарь») — get a dictionary definition.
    - `/game_info` — full list of commands and features.
- **Scoring & leaderboards** — «Мой счёт», «Мой рейтинг», «Рейтинг чата» (top 10 players per chat).
- **User suggestions** — messages starting with «Пожелание» are forwarded to the admin.
- **User-submitted questions** — messages starting with `#` are forwarded to the admin for review.
- **Mute prefix** — messages starting with `*` are ignored by the bot.
- **Per-chat state** — settings, scores, and question queues are stored per chat in `temp/`.

---

## Requirements

- PHP 8.2+ with extensions: `fileinfo`, `intl`, `json`, `mbstring`, `curl`.
- **Composer** (for autoloading).
- **Web server** with HTTPS (Nginx + PHP-FPM recommended). Telegram requires HTTPS for webhooks — a self-signed certificate is acceptable if uploaded to Telegram via `setWebhook`.
- A **Telegram bot token** from [@BotFather](https://t.me/BotFather).
- Your **Telegram user ID** (get it from [@userinfobot](https://t.me/userinfobot)) — used as the admin ID for forwarded suggestions and questions.

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/Alexey96may/tg-vocab-quiz.git
cd tg-vocab-quiz
```

### 2. Configure environment variables

Copy .env_example to .env and fill in your credentials:

```bash
cp .env_example .env
```

Required variables:

- TG_BOT_TOKEN — bot token from @BotFather.
- TG_ADMIN_ID — your Telegram user ID (from @userinfobot) for forwarded suggestions and user-submitted questions (#).

### 3. Install dependencies

```bash
composer install
```

### 4. Configure Telegram webhook

- Serve the webhook handler over HTTPS and register your endpoint URL using the Telegram Bot API setWebhook method.
