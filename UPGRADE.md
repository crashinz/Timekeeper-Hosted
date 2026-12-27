# Timekeeper update

Keep the existing Discord endpoint and every-minute cron schedule. Download a private copy of state.json before upgrading. Upload only the files below to the private streakbot folder beside public_html. Never mirror the whole folder. Keep config.php, state.json, registered.json, backups and all other existing files. Do not rerun import.php.

1. Upload calendar.php, extras.php, keepsakes.php, enhancements.php, features.php, storage.php, core.php, commands.json and cron.php in that order. The next successful minute job registers the new commands and updates changed definitions. Check /streakhelp for 45 commands.
2. Optional private history import. Upload legacy-dates.json to the private folder. This dated list takes priority over the older legacy-days.json. Each entry has start and last as inclusive YYYY-MM-DD dates and days as a matching whole number. Run /streaklegacy with a name to preview. Choose action Apply and confirm. This replaces the imported list for that name and includes it in stats and records. Import only completed runs that do not overlap Discord history. The current timer and dated release history are unchanged. Remove the file from the host after applying if desired. The imported list remains in the timer and backups. Use action Remove to clear it from the timer.
3. Optional profile update. Upload timekeeper.png last to request one change to the Discord bot username, avatar, application icon and description. After two or three minutes check /streakhealth. An existing server nickname can override the bot username. If Discord rejects an update, check the Bot and General Information tabs in the Developer Portal. The cron job writes profile-status.json to avoid repeated requests. Removing that status file while the PNG is present requests a retry.

## Dashboard controls and new commands

- The first row opens private statistics, achievements, the annual calendar, the five longest runs and help. With several timers, choose one privately. Buttons are visible to everyone with access to the dashboard.
- A second row appears when there is a countdown. Only a matching timer manager Discord account can use the Decrease (subtract) or Increase (add) button. Use /streakstyle with a member mention or ID to assign the timer manager. A typed display name cannot identify the account. Enter days, hours and minutes, review the finish times privately, then confirm within 60 seconds. The original user, unchanged timer and current timer manager are checked again. Paused or expired timers and changes that reduce the time to zero are rejected. Existing manager slash commands are unchanged.
- /streakstyle and /setstreak accept first title and second title. Leave them blank for timer manager and participant, or use reset to restore defaults. These labels grant no permissions.
- /envelope name:Example date:2027-02-14 message:Your text schedules a silent channel post at 2 PM Eastern. The timer manager can omit the message to check it, enter clear to remove it or omit both fields to list dates. One message per date, up to 30. Envelopes remain with the series across stops and restarts. Changing the timer manager or deleting the timer clears them. Missed deliveries catch up during the next 2–6 PM Eastern window. Hosted state and backups contain the text.
- /celebration sets the timer manager's end message. It posts silently on the next minute job after /stopstreak, or joins the existing countdown completion alert. Canceling or deleting a timer does not trigger it.
- /streakcabinet shows earned tier counts, day awards and cumulative progress. Lifetime milestones are 100 days, 365 days and each multiple of 500 days, across count-ups of the same name. Existing totals and imported data establish a baseline. New lifetime milestones post silently during the afternoon window when anniversary alerts are enabled.
- /streaktop includes the active run and imported records. /streakdays accepts an optional year. The private calendar shows three months per page with numbered tiles. Enable Attach Files and Embed Links for the bot to display the image. Calendar dates are Eastern. Gaps between recorded runs are inferred, and unknown dates are separate. These three reports are private.
- Set `seasonal:True` in `/streakstyle` or `/setstreak` for automatic holiday themes. The bot applies Valentine’s Day on February 14, Christmas on December 24–25 and New Year on December 31–January 1, using Eastern time. It restores your saved theme afterward. Set seasonal to False to turn it off immediately. Older Seasonal profiles retain Metallic as their everyday theme. Each holiday can also be selected directly. An all-day anniversary banner uses the actual milestone time. Animated sparkles and custom keys fall back to standard emoji while Discord icons load.

## Public and private lookups

Use /streakp to check a timer privately or /streaksp for the active list. /streak and /streaks remain public. Emoji, rename, pause and resume replies are private. Dashboard changes remain visible. For the complete list, use /streakhelp.

## timer manager messages, reviews and previews

- /keymessage name:Reading message:Your text shows a private confirmation. Confirm to put it below the timer on the dashboard and in /streak. The announcement text is visible to the channel.
- /milestonemessage name:Reading month:2 message:Your text adds a message to the second monthly announcement. Use days instead for 100, 365 or 1,000 days. A given milestone has one message. It goes out with the usual announcement at 2 PM Eastern on that date, even if the actual milestone is later. Keep anniversaries enabled and the timer running. Pauses or disabled announcements can cause a message to be missed.
- Assign a Discord @mention or member ID in /streakstyle. Only the assigned account can manage these messages in Discord. A typed nickname alone cannot identify the author. Omit message to view the saved text or enter clear to remove it. Confirm within a minute. Messages belong to the current run. Starting over or changing timer manager clears them. Hosted state and backups contain message text, so people with file access can read it.
- /streakyear name:Reading year:2025 shows a private review. Omit year for the current year. Eastern calendar years divide time across New Year. Imported dates count whole days, including the last active date. An ended run's full length counts toward the best ending that year. Time adjustments and older pauses can make Discord history approximate. Undated imports do not count.
- /streakpreview name:Reading privately compares eight theme options. Choose one theme for a full preview. Apply via /streakstyle, selecting Match theme for the bar. Burgundy & Gold adds a burgundy border with gold details. Tier medals and metallic locks are application emojis generated automatically. A narrow Discord window can wrap the progress label.

## Display and records

- /setstreak accepts theme, bar, timer manager and participant. /streakstyle changes them without restarting. Use a name or @mention for each person. Enter clear to hide either field independently. Both names appear on the detailed dashboard and /streak without pings. Classic uses squares, Metallic uses tier-colored segments, Midnight uses a fine line and Lock & Key uses lock wording with metallic segments for count-ups or a row of locks for countdowns. Choose Match theme to reset an explicit bar. Countdown editing sets a new total. Locks fill toward the key as time passes.
- Metallic segments are created as application emojis as needed. A text bar appears until the next refresh or if setup fails. To rebuild a stale cache after removing emojis on Discord, remove bar-icons.json from the private folder.
- /streakcalendar privately shows upcoming dates. Diamond I, II and III start at months 6, 9 and 12. Special awards use 100, 365 and 1,000 elapsed days. The anniversary setting controls their 2 PM Eastern notices.
- /streakbest sets a prior benchmark without adding a run. Longer recorded runs still count. Choose automatic history to remove the manual benchmark. The bot highlights a new best after one full second beyond the record and sends a silent channel announcement on the next minute check. Importing, setting a benchmark or editing time does not replay old records. /streaksettings controls record notices.
- /streakrecordp, /streakhistoryp and /streakcomparep show the same results as their public versions only to the requester. Each private version is listed immediately below its public version in /streakhelp.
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
