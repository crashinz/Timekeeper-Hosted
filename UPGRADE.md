# Timekeeper update

Keep the existing Discord endpoint and every-minute cron schedule. Download a private copy of state.json before upgrading. Upload only the files below to the private streakbot folder beside public_html. Never mirror the whole folder. Keep config.php, state.json, registered.json, backups and all other existing files. Do not rerun import.php.

1. Upload enhancements.php, features.php, core.php, commands.json and cron.php in that order. The next successful minute job registers the five new commands and updates changed definitions. Check /streakhelp for 31 commands.
2. Optional private history import. Upload legacy-days.json, a JSON list of whole-day durations, only to the private folder. Run /streaklegacy with a name to preview. Choose action Apply and confirm. This replaces the imported list for that name and includes it in stats and records. Import only completed runs that do not overlap Discord history. The current timer and dated release history are unchanged. Remove the file from the host after applying if desired. The imported list remains in the timer and backups. Use action Remove to clear it from the timer.
3. Optional profile update. Upload timekeeper.png last to request one change to the Discord bot username, avatar, application icon and description. After two or three minutes check /streakhealth. An existing server nickname can override the bot username. If Discord rejects an update, check the Bot and General Information tabs in the Developer Portal. The cron job writes profile-status.json to avoid repeated requests. Removing that status file while the PNG is present requests a retry.

## Display and records

- /setstreak accepts theme, bar, timer manager and participant. /streakstyle changes them without restarting. Use a name or @mention for each person. Enter clear to hide either field independently. Both names appear on the detailed dashboard and /streak without pings or permission changes. Classic uses squares, Metallic uses tier-colored segments, Midnight uses a fine line and Lock & Key uses lock wording with metallic segments for count-ups or a row of locks for countdowns. Choose Match theme to reset an explicit bar. Countdown editing sets a new total. Locks fill toward the key as time passes.
- Metallic segments are created as application emojis as needed. A text bar appears until the next refresh or if setup fails. To rebuild a stale cache after removing emojis on Discord, remove bar-icons.json from the private folder.
- /streakcalendar privately shows upcoming dates. Diamond I, II and III start at months 6, 9 and 12. Special awards use 100, 365 and 1,000 elapsed days. The anniversary setting controls their 2 PM Eastern notices.
- /streakbest sets a prior benchmark without adding a run. Longer recorded runs still count. Choose automatic history to remove the manual benchmark. The bot highlights a new best after one full second beyond the record and sends a silent channel announcement on the next minute check. Importing, setting a benchmark or editing time does not replay old records. /streaksettings controls record notices.
- /streakstats shares results publicly. /streakstatsp shows the same figures only to you. Each includes imported durations in completed statistics and shows a lifetime total with the current count-up. /streakrecord compares the live timer to its benchmark. /streakhistory, comparisons and CSV exports use dated Discord runs only.

## Dates and dashboard

Each count-up uses the original start date in America/New_York. The dashboard shows a monthly progress bar, time remaining, the best completed run and the number of previous runs. Starting on October 30 means November 30, December 30, January 30, February 28 or 29, then March 30. Badges and countdowns use the original Eastern start time. The announcement is scheduled for 2 PM Eastern on that date, even if the anniversary falls earlier or later. There is no second announcement at the anniversary time. A missed run can catch up until 6 PM Eastern that day. Paused timers do not announce. Changing the elapsed duration leaves the calendar date intact. Starting a new run resets the date.

Badges reflect completed calendar months. Bronze (1), Silver (2), Gold (3), Platinum (4–5) and Diamond I (6–8), II (9–11) and III (12+). Every monthly anniversary is announced, including yearly milestones. The 2 PM silent dashboard repost is separate. Achievement alerts keep their normal notifications.

## Other commands

Everyone can use /streakcompare with an optional previous run number. Without a current count-up, the last completed run is compared against earlier runs. /streakhelp lists all commands privately.

Members with Manage Server can use the following commands.

- /streakemoji accepts one emoji or a Discord custom emoji in message format. Use reset for the default.
- /streaksettings controls anniversaries, record alerts and compact display for the channel. Omit the options to inspect the settings.
- /addtime and /subtracttime adjust running or paused timers after confirmation.
- /streaknotes reads or sets a note on a completed run. Use the numbers from /streakhistory. The most recent run is the default. Enter clear to remove a note.
- /streaklog shows the latest 200 changes, ten per page. It begins at installation.
- /streakhealth reports the last completed minute job and the latest backup. A delay over three minutes triggers a warning when you check.
- /exportstreaks sends a private CSV of completed runs, including notes. Optionally choose one name. Allow the bot to attach files.
- /streakrestore lists backups. Use the backup option to select a snapshot and confirm within one minute. This replaces all timers and history. The current dashboard, server settings and activity log stay in place. A pre-change snapshot is saved if timers change.

## Manual backups

Download state.json and the private backups folder periodically. Store them securely outside the website and GitHub. No automatic off-site uploads are enabled. The bot retains 14 daily backups and 30 pre-change snapshots.
