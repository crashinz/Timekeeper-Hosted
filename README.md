# StreakBot for PHP hosting

See [Monthly anniversaries update](UPGRADE.md) for the 26 commands, deployment order and backup instructions.

This PHP edition handles Discord slash commands over HTTPS. A once-per-minute cron job updates the dashboard, sends alerts, and backs up timers. The daily dashboard check runs at 2 PM Eastern and accounts for daylight saving time.

## Restore an existing installation

1. Preserve the private PHP hosting folder, especially `config.php`, `state.json` and `backups/`. Keep those copies outside GitHub and outside the web root.
2. Restore only the source files to their matching directories. The private `streakbot/` folder sits beside `public_html/`. Only `public_html/streakbot/index.php` belongs in the website.
3. On a new server, restore your private configuration in setup mode and your current state file. If necessary, use a copy of a known good backup as `state.json`. Do not reimport old desktop files over current state.
4. Run the private `check.php` from the command line in setup mode. Verify the Discord endpoint and the one-minute cron job before enabling live mode. Keep only one scheduler active.

See [SETUP.txt](SETUP.txt) for an initial migration or rollback. The Windows version is preserved separately in StreakBot-Local. Existing Discord command registrations are reused.

## Test a clean checkout

Use PHP 8.1 or later with cURL, Sodium and mbstring enabled. Run these tests locally, away from the live application.

```sh
php test.php
php calendar-test.php
php http-test.php
```

The second test uses a temporary localhost server and generated test keys. The repository includes only a placeholder configuration. Runtime settings, timers, logs and backups are excluded by default.
