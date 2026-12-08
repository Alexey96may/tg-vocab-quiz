# Roadmap — tg-vocab-quiz

This roadmap outlines how **tg-vocab-quiz** evolves from a working Greek–Russian Telegram vocabulary quiz bot into a flexible, multi-language quiz engine while keeping dependencies minimal and raw Telegram webhook handling transparent.

## Guiding Principles

- **Minimal Dependencies:** Keep the core framework-free in PHP, using `composer` for PSR-4 autoloading and PHPUnit tests, and handling Telegram webhook payloads and Bot API calls directly without heavy SDK bloat.
- **Language-Agnostic Core:** Separate quiz mechanics, scoring, and chat state from hardcoded language strings, greetings, and dictionary formats.
- **Gradual Storage Evolution:** Start simple with local files/JSON or embedded storage, and introduce clean storage abstractions before moving heavy querying or multi-chat concurrency to a full database.

---

## Upcoming Milestones

### `v0.1.0` — Baseline & Documentation Polish

- Document current architecture, webhook setup, and configuration (`TG_BOT_TOKEN`, `TG_ADMIN_ID`, `temp/` state files).
- Establish contribution rules (`CONTRIBUTING.md`) and project documentation in `docs/`.
- Keep existing Greek ↔ Russian (`toRus` / `toGreek`) quiz flow, 4-option hints, etymology hints, dictionary lookups, leaderboards, and admin forwarding (`Пожелание`, `#`, `*` mute prefix) stable.

### `v0.2.0` — Language Packs & Decoupled Strings

- Extract hardcoded greetings, command triggers, UI replies, and word-pack schemas into configurable language packs (starting with Greek ↔ Russian as the default pack).
- Generalize game modes beyond `toRus` / `toGreek` so any source/target language pair can be configured cleanly.
- Add clear guidelines and examples for adding new language and dictionary packs.

### `v0.3.0` — Storage & Data Layer Decisions (Files vs. Database)

- Introduce repository/storage interfaces for **quiz items/questions** and **user scores/leaderboards**.
- Evaluate and compare storage backends for different workloads:
    - **File-based / JSON:** zero setup, easy inspection and backups, good for small chats and local/single-instance setups, but prone to concurrency/locking overhead and harder filtering as dictionaries grow.
    - **SQLite (embedded):** single-file database with real queries, indexing, and transactions without running a separate database server.
    - **Relational DB (MySQL / PostgreSQL):** best when scaling across many active group chats, complex user stats, or concurrent writes.
- Ship a clean default adapter plus a documented migration path when a chat or deployment outgrows plain files.

### `v0.4.0` — Extended Telegram Update Types

- Add dedicated answer/update handlers for additional Telegram payload types:
    - `video`
    - `document`
    - `location` (and venue data)
    - `poll`
    - `pinned_message`
- Ensure unrecognized or non-quiz message types fail safely and log cleanly without breaking active group chats.

### `v0.5.0` — Voice & Media Capabilities (Optional / Pluggable)

- **Speech-to-Text (voice message transcription):** allow voice answers to be transcribed into text attempts when configured, while keeping text-only mode working out of the box.
- **Text-to-Speech (question/answer audio):** optionally synthesize pronunciation or audio prompts/answers without forcing heavy audio dependencies on users who only want text quizzes.

---

## Open Questions & Future Ideas

- Per-chat configuration (difficulty levels, topic filters, allowed hint types).
- Admin moderation workflow for user-submitted questions (`#`) and suggestions (`Пожелание`).
- Export/import formats for community word lists and etymology notes.
