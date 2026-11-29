# Release checklist

What to do before releasing the free theme on WordPress.org.

## Open before the first release

- **The WordPress.org review form** (`review` in `welcome_links()`, `inc/admin-welcome.php`): it opens only once the theme is listed, so check it then. Every other external link in the zip was checked on 2026-11-29: the welcome page, the theme header (Theme URI and Author URI), and the readme credits.

## Every release

- **Theme Check** on a clean WordPress with the `git archive` zip of the theme: no required or warning items.
- **PHP 7.4:** `vendor/bin/phpcs --standard=PHPCompatibilityWP --runtime-set testVersion 7.4- functions.php index.php inc blocks`. GitHub runs it on every push, so the last run on `main` should be green.
- **Coding standards:** `composer run wpcs:scan`.
- **No PHP notices** on any page, signed in and out, with EDD on and off, and with Digimia Pro on and off. Two messages are expected with EDD off on a site with the demo content, and neither comes from Digimia: `map_meta_cap` notices from the dashboard's Recent Comments box (comments left on products, whose post type is gone), and an Action Scheduler "invalid_schedule" cron line EDD leaves behind.
- **Patterns:** every pattern parses without invalid blocks in the editor, with Pro active.
- **Translations:** `wp i18n make-pot` runs without warnings for the theme (`digimia`).
- **Visual check:** `yarn test:visual` with Pro active matches the baseline, and the free pages match it with Pro switched off (see `visual-regression.md`).
- **Image credits:** every photo in `patterns/images/` is credited in `readme.txt`, with no credit left for a file that moved or was removed.
- **Theme zip** (`yarn dist`, which runs `tools/dist.sh`): it stops if `style.css` and `package.json` give different versions or `readme.txt` has no changelog entry for the version, warns about uncommitted changes and a missing `v<version>` tag, then builds `digimia.zip` from the last commit with `git archive`, which leaves out `tests/`, `docs/`, and `tools/` (`.gitattributes`).
- **Version and changelog:** raise `Version` in `style.css` and `version` in `package.json`, and add a `= <version> =` entry to the changelog in `readme.txt` with the changes as you make them.
- **GitHub release:** after merging into `main`, tag the commit (`git tag v<version>`, then `git push origin v<version>`). The tag starts `.github/workflows/create-release.yml`, which publishes the theme zip; a push to `main` alone publishes nothing.
