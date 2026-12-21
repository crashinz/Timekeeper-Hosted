# Monthly anniversaries update

For a working hosted installation, keep the current Discord endpoint and every-minute cron schedule.

1. Download a private copy of state.json before upgrading. Keep your existing config.php, state.json, backups folder and dashboard data.
2. Copy the five update files into the private streakbot folder beside public_html. Upload features.php first, then core.php, storage.php, commands.json and finally cron.php. Do not mirror or delete other files. Do not run import.php.
3. On the first successful minute job the bot registers ten new commands in the configured server and writes registered.json. It leaves the existing 16 commands in place. A partial registration resumes on a later run.
4. Check /streakhelp for 26 commands, /streakhealth for the scheduler and /streak for your active timer. Check that the existing dashboard updates after a minute. If registration stalls, view the PHP hosting cron output. Keep config.php and credentials private.

## Dates and dashboard

Each count-up uses the original start date in America/New_York. The dashboard shows a monthly progress bar, time remaining, the best completed run and the number of previous runs. Starting on October 30 means November 30, December 30, January 30, February 28 or 29, then March 30. Badges and countdowns use the original Eastern start time. The announcement is scheduled for 2 PM Eastern on that date, even if the anniversary falls earlier or later. There is no second announcement at the anniversary time. A missed run can catch up until 6 PM Eastern that day. Paused timers do not announce. Changing the elapsed duration leaves the calendar date intact. Starting a new run resets the date.

Badges reflect completed calendar months. Bronze (1), Silver (2), Gold (3), Platinum (4–5) and Diamond (6+). Every monthly anniversary is announced, including yearly milestones. The 2 PM silent dashboard repost is separate. Achievement alerts keep their normal notifications.

## New commands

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
