# Changelog

## 1.0.4

- Tested up to Kanboard 1.2.58.
- Updated README's *Other plugins* section with descriptions and links for [DraftPunk](https://github.com/christefano/DraftPunk), [KanDo](https://github.com/christefano/HmmYeah), [KanDo](https://github.com/christefano/KanDo), [LoveTheme](https://github.com/christefano/LoveTheme), and [TimeLord](https://github.com/christefano/TimeLord).
- The question bar now remembers per browser whether it's expanded or collapsed.

## v1.0.3

- Tested with Kanboard 1.2.55.
- Added a "Hide the questions" checkbox at the top of the settings page. It hides the question buttons on every page.
- Renamed the "Display questions" box on the settings page to "Questions".
- With [KanDo](https://github.com/christefano/KanDo) installed, each question that is turned on is also an action in its command palette. An action opens the answer on the Overview page, even when the buttons are hidden. Admins also have a "BusyBee settings" action.
- The Close link sits on the same line as the answer when the questions are hidden.
- Text in the answer tables is the same size as the text around it. Kanboard shrinks tables to 90%, and the project line under a task title was smaller still.

## v1.0.2

- Click the BusyBee icon to hide or reveal the question bubbles.

## v1.0.1

- Added screenshots.
- Added a "What's being worked on?" question to show what's changed in the last 30 days. It show any new edits, moves, new comments, subtasks, attached files, or if a task is closed.
- Fixed "N tasks in N folders" merging every project that isn't in a folder.
- When using [SortaFolders](https://github.com/christefano/SortaFolders) v1.0.1 or later, "What is blocked?" shows "A task in a project you cannot see" for a blocker in a project that hidden by SortaFolders (except for admins, who can see everything).
- The answer pager's Previous and Next links no longer have hover text that just repeated the link text.
- Fixed the missing visible outline for question buttons when they're selected from the keyboard with the Tab key.
- Fixed the "What is blocked?" question bubble showing "A task in a project you cannot see" for a blocker in a project that you can open when that project is in another folder or is closed.
- Fixed a question link dropping the sort order, direction, and page of the list under the bar.
- The question icon and the answer icon on the settings page are each their own fieldset with their own legend.
- An answer loads at most 25 rows from the database, and answers now have a pager if there are more than 25 rows.
- Fixed the bar not showing on *My* dashboard pages when SortaFolders is installed but turned off, which only happens on a database it doesn't support.
- The plugin description names the Overview page.
- Docs rewrite: INSTALL and README have typos fixed.
- Added tests.

## v1.0.0

First initial release.
