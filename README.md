# pastebin

A simple PHP + MySQL pastebin (2021). Users paste text or code, get a shareable link, and can view the raw text, download it, or search pastes. Syntax highlighting is provided by [EnlighterJS](https://github.com/EnlighterJS/EnlighterJS) (bundled in `Build/`, `Source/`) and the UI uses Bootstrap.

## Pages
`index.php` (create paste), `raw.php`, `download.php`, `search.php`, `about.php`, `policy.php`, `terms.php`.

## Setup
1. Create a MySQL database and import `BIN.sql` and `users_online.sql`.
2. Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables (see `include/db.php`).
3. Serve the folder with PHP 7+ (e.g. `php -S localhost:8000`).

## Status
Abandoned / archived project, kept for reference. Hardcoded database credentials that used to live in `include/db.php` were removed; they remain in git history, so treat them as compromised.
