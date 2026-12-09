# Development Log

## 31-08-2026

### Goal

Set up the basic structure of Daymark.

### Completed

* Created GitHub repository
* Set up PHP project
* Thought about the structure and content
* Created documentation
* Learned Git instead of GitHub Desktop
* Created database connection

### Problem

I ran into a problem with how I could professionally document this project while working on it.

### Investigation

I looked at multiple projects online from other developers and found a docs folder structure that I recreated for my own project.

### What I learned

I learned how to write documentation more professionally and that kebab-case is often used for file names.

### Next

* Continue building the MVP

## 01-09-2026

### Goal

Build the HTML and CSS for the register and login pages.

### Completed

* register.php
* login.php
* auth.css
* Relearned CSS

### Problem

* I had not used CSS for a long time, so I could not make the page look exactly how I wanted.

### Investigation

* I followed a CSS crash course and watched some YouTube videos.

### What I learned

* CSS (flexbox, parent elements)

## 02-09-2026 + 03-09-2026

### Goal

* Create a database ERD
* Create the database
* Build the backend of register.php, including error checks and adding user data
* Learn PHP OOP

### Completed

* Created the database
* Added the users table
* Added the backend to register.php
* Created Auth.php and learned PHP OOP
* Finished Auth.php so a user can create an account

### Problem

* While working on Auth.php, I realized that PHP OOP is very different from what I had learned before.

### Investigation

* I had to do some research and study to understand the code I was writing.

### What I learned

* Classes, objects, properties and methods
* Constructors and `$this`
* Public, private and protected
* Inheritance and static methods
* Type declarations and autoloading

### Next

* Build the login backend and the first pages (index, nav, footer)

## 04-09-2026

### Goal

Build the landing page and the shared layout parts.

### Completed

* `index.php` (MVP)
* `nav.php` and `footer.php` partials
* Improved `Auth.php` so users can be saved in the database

## 14-09-2026 – 16-09-2026

### Goal

Build the habits page and log habits per day.

### Completed

* Exported the database to `daymark.sql`
* Create and delete habits (`habits.php`)
* `habit_logs` table: a habit can be checked off per date
* Showing the dates of the current week (Monday to Sunday) with a loop
* Clicking a day again removes the log (toggle)
* CSS class `done` when a habit is already logged
* Counters for active habits and completed habits
* Removed repeated code for the seven days by using a loop

### Problem

* Git gave an error, so not all features were committed at once.
* *(add: other problems with habit_logs)*

### What I learned

* Why habit logs need their own table instead of storing the days in `habits`
* *(add)*

## 19-09-2026 – 23-09-2026

### Completed

* Styled the habits page
* Pop-up to add a habit
* Icon selection for a habit (water, gym, work, meditate)
* Improved the HTML and CSS of the dashboard header

## 28-09-2026

### Completed

* Daily check-in MVP: mood, energy, productivity, sleep and a note
* Average score per day (`overall_day`) and averages over all check-ins

## 01-10-2026 – 05-10-2026

### Goal

Build the goals page.

### Completed

* HTML and CSS of `goals.php`
* `Goals` class: create, edit, delete and get goals
* Validation (empty title, target ≤ 0, current > target, due date in the past)
* Filtering goals (all, new, old, active, completed)
* Total progress of all goals in %
* Notifications with a type (`success`, `warning`, `error`)
* Random quotes in the header
* More detailed requirements

## 06-10-2026

* Created `README.md`

## 22-10-2026 – 03-11-2026

### Goal

Make the dashboard dynamic.

### Completed

* Dashboard with data from the database: goal progress, active and completed goals, today's habits, today's check-in
* Check-in streak (consecutive days)
* Greeting based on the time of day, and today's date
* Weekly progress chart of the habits with Chart.js (PHP → `json_encode` → JavaScript)
* Improved error messages
* New documentation

### What I learned

* How data from MariaDB ends up in a JavaScript chart: the PHP class gets the data, PHP turns it into JSON and Chart.js draws it
* *(add)*

## 26-11-2026

### Goal

Security improvements and updating the documentation.

### Completed

* `requireLogin()` in `bootstrap.php`: pages with personal data redirect to `login.php` when the user is not logged in
* Owner check for habits: deleting and checking off only works for your own habits (`AND user_id = ?` and `isOwner()`)
* `htmlspecialchars()` on user input that is shown on the page (habits, goals, first name)
* Habit frequency limited to a maximum of 7 per week
* Updated requirements, design, database and testing documentation

### Problem

* Code review showed that you could open pages without logging in, and that you could delete another user's habit by changing the `habit_id` in the form.

### What I learned

* Never trust data from a form: always check on the server that the data belongs to the logged-in user
* XSS and how `htmlspecialchars()` prevents it

### Next

* Fix the check-in card and link on the dashboard (see T-17)
* Add the habit chart to the dashboard
* Edit habit
* Add foreign keys and `UNIQUE(habit_id, log_date)` to the database
* Run the TODO tests in `06-testing.md`

## 09-12-2026

### Goal

Finish the habits page, fix bugs and clean up the project.

### Completed

* Edit habit: the pencil button opens the pop-up filled with the current values (same pattern as goals)
* Per habit: "x / frequency this week", plus the stats "Completed today" and "Completed this week"
* Fixed: editing a goal changed the wrong goal (the pop-up used the id of the last goal in the list)
* Fixed: the check-in card on the dashboard (broken HTML, duplicate `if`, wrong link)
* Renamed `tasks.php` / `tasks.css` to `habits.php` / `habits.css`, so the name `tasks` is free for To-Dos
* Navigation and footer: removed placeholder links, added Dashboard and Log out, fixed the logo and icon paths
* Removed old commented-out code and the unused `footer.html` / `footer.css` test files

### Next

* Notes page
* Run the TODO tests in `06-testing.md`
