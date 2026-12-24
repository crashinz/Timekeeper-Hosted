# Timekeeper

Timekeeper is a Discord timer bot for one server and one text channel. Track elapsed time or count down to a target, save past runs, celebrate milestones and keep a live dashboard. The web host receives Discord commands over HTTPS. A scheduled PHP task refreshes the dashboard and sends alerts every minute. Your computer can be off.

**Already using the hosted bot?** Follow the [update guide](UPGRADE.md). Keep your existing configuration, state and backups. The instructions below start a new installation. For the original Windows bot, see [desktop migration and rollback](SETUP.txt).

## 1. Check your host

The repository name mentions PHP hosting, but any host meeting these requirements can run the bot. Ask your provider these questions before buying a plan.

- Can I serve an HTTPS URL that accepts Discord POST requests without a login, redirect or browser challenge?
- Can I run 64-bit PHP 8.1 or newer in both the website and the command line (CLI)? Use a currently supported version. Enable cURL, Sodium, mbstring, JSON and zlib in both. The website and scheduler may have different PHP settings.
- Can I schedule a **PHP CLI command every minute**, with outgoing HTTPS to `discord.com`? A service that only visits a URL cannot run the private scheduler.
- Can PHP read and write a persistent folder **outside every public website**? The web process and scheduler must share that folder, including file locks and atomic renames. Use one installation and one scheduler.

No database, Node.js process, Gateway connection or paid hosting add-on is required by the code. Static hosting and temporary filesystems alone are unsuitable.

## 2. Create your own Discord application

1. Open the [Discord Developer Portal](https://discord.com/developers/applications), choose **New Application** and give it a name. Use a dedicated app because Timekeeper updates commands with matching names in the configured server.
2. In **General Information**, copy the **Application ID** and **Public Key**. Under **Bot**, obtain the bot token. Keep it secret. Resetting a token invalidates the previous one. Never send it in chat or commit it to Git.
3. In **Installation**, enable **Guild Install** with the `bot` and `applications.commands` scopes. Use the install link to add the bot to your server. For a private app requiring no default install link, set the link to **None** and use **OAuth2 → URL Generator** with the same scopes to invite it yourself. See [Discord's installation guide](https://docs.discord.com/developers/quick-start/getting-started).
4. In the target text channel, allow **View Channel**, **Send Messages**, **Embed Links**, **Read Message History**, **Pin Messages** for repinning, and **Attach Files** for exports. Members need **Use Application Commands**. Check channel overrides against [Discord's permissions list](https://docs.discord.com/developers/topics/permissions). Administrator access and privileged intents are unnecessary.
5. In Discord, enable **User Settings → Advanced → Developer Mode**. Right-click the server and the channel to copy their respective IDs. Leave the Interactions Endpoint URL empty until step 5 below.

## 3. Put the files in the right place

Get a clean copy of this repository. If access is restricted, the repository owner must give you access. Upload the contents of the repository's `streakbot/` directory to a new **private** folder. Upload just the public endpoint to your website. Example layout for a host using `public_html`:

```text
/home/alex/
├── public_html/                 website document root
│   └── streakbot/
│       └── index.php            from public_html/streakbot/index.php
└── streakbot/                   private folder
    ├── commands.json
    ├── config.example.php
    ├── state.example.json
    ├── cron.php
    └── ... all other files from the repository's streakbot/ folder
```

A document root named `www`, `htdocs` or `httpdocs` works the same way if the private folder is its sibling. For a different layout, edit the `require` line in the **public** `index.php` to point to the real private storage script. For example:

```php
require '/home/alex/private/timekeeper/storage.php';
```

Use that same private directory for all CLI commands. If PHP's `open_basedir` blocks it, ask the host to allow access. Never move private files into a public directory to solve a permissions error. Keep the repository root, tests and .git directory off the website.

## 4. Configure and initialize

In the **private** folder, copy [config.example.php](streakbot/config.example.php) to `config.php`. Replace only the placeholder text inside each pair of single quotes. Keep the IDs quoted and leave `'live'=>false` without quotes around `false`.

| Setting | Where it comes from |
| --- | --- |
| `app` | Discord Application ID |
| `public_key` | Application Public Key, 64 hexadecimal characters |
| `server` | Discord server ID |
| `channel` | Text channel ID |
| `token` | Bot token, without a Bot prefix |

**Only for a brand-new installation**, copy [state.example.json](streakbot/state.example.json) to `state.json` in the private folder. This starts with no timers and the dashboard off. Never overwrite an existing `state.json`. Skip `import.php` unless migrating from the desktop version.

## 5. Verify before going live

Use the host's terminal or temporary scheduled tasks. Replace `/usr/bin/php` with the host's CLI PHP executable and `/home/alex/streakbot` with the private path. If the panel supplies part of the command, enter only the remainder.

```sh
/usr/bin/php /home/alex/streakbot/preflight.php
# Run preflight again at least 30 seconds later
/usr/bin/php /home/alex/streakbot/preflight.php
/usr/bin/php /home/alex/streakbot/check.php
/usr/bin/php /home/alex/streakbot/cron.php
```

Look for **Across runs: PASS**, **Discord HTTPS: PASS**, a Discord read check with **0 timers**, then **Setup mode. No Discord changes.** Remove temporary tasks.

In the Developer Portal under **General Information**, set **Interactions Endpoint URL** to `https://your-domain.example/streakbot/index.php`, replacing the example domain. Save and wait for Discord to accept its signed verification request. The endpoint can verify requests before live mode. A browser visit returns HTTP 405 because it uses GET. Discord sends POST. See [Discord's interaction documentation](https://docs.discord.com/developers/interactions/receiving-and-responding).

## 6. Start the scheduler and test

In a cron editor that accepts complete lines, use the following with your paths:

```cron
* * * * * /usr/bin/php /home/alex/streakbot/cron.php
```

In cPanel, Plesk or a similar control panel with separate schedule fields, choose every minute and enter only the command after the five stars. Use the PHP script task type when the panel supplies the PHP executable. Never use a public URL for cron.

Set `'live'=>true` in the private `config.php`. On the first successful runs the scheduler registers all 40 server commands. Registration resumes after interruptions. Allow a few minutes, then try these in the configured channel.

1. `/streakhelp` privately lists all commands. `/streakhealth` checks the scheduler and backups for a server manager.
2. `/setstreak name:Example direction:Count up` starts a timer **publicly**. Use a test name and a channel where posting is appropriate.
3. `/streakp name:Example` checks one timer privately. `/streaksp` lists active timers privately.
4. `/streakpreview name:Example` previews themes privately. `/dashboard` enables the shared dashboard at the next refresh.

## Privacy and maintenance

| Public result | Private equivalent |
| --- | --- |
| `/streak` | `/streakp` |
| `/streaks` | `/streaksp` |
| `/streakstats` | `/streakstatsp` |
| `/streakrecord` | `/streakrecordp` |
| `/streakhistory` | `/streakhistoryp` |
| `/streakcompare` | `/streakcomparep` |

Private replies are visible only to the requester. Changes to a shared timer still appear on its dashboard. The dashboard refreshes every minute and checks for a silent repost and repin at 2 PM Eastern. Discord may generate its own pin notice. Milestone notifications also use Eastern time. See [features and backups](UPGRADE.md) for details.

Keep `config.php`, `state.json`, imported files and `backups/` private. State and backups can include IDs, notes and scheduled messages. Download copies periodically to secure storage. Keep one scheduler active when moving hosts. To pause the installation, set `live` to false and disable the scheduled task.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Endpoint verification fails | Use the final HTTPS URL without redirects. Verify the public key, web PHP extensions, server clock, signature headers and private storage path. Check PHP logs without publishing credentials. |
| Could not open input file | Confirm the absolute CLI path and whether the control panel already adds a home directory prefix. |
| No slash commands | Check cron output, live mode, bot installation, scopes and server ID. If Discord registration was removed manually, rename private `registered.json` to force a refresh. |
| Commands work but dashboard does not | Run `/streakhealth`, check the minute job and channel permissions, then run `/dashboard`. |
| No metallic graphics yet | Check zlib, outgoing HTTPS and cron logs. Text bars are used until application emojis are ready. |

## Local tests

From a clean checkout with no live configuration or state, run `php test.php`, `php calendar-test.php` and `php http-test.php`. The last test starts a temporary localhost server and uses generated test keys. No real Discord token is required.
