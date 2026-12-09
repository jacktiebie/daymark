# Design – Daymark

## 1. Folder structure

```
dayMark/
├── app/                      Code that cannot be opened directly in the browser
│   ├── bootstrap.php         Starts the session, connects to the database, requireLogin()
│   ├── classes/              One class per part of the app (OOP)
│   │   ├── database.php      Database – creates the PDO connection
│   │   ├── auth.php          Auth – sign up, log in, log out
│   │   ├── habits.php        Habits – habits and habit_logs
│   │   ├── goals.php         Goals – goals and progress
│   │   └── dailyCheckins.php dailyCheckin – check-ins and averages
│   └── views/partials/       Reusable pieces of HTML (header, nav, footer)
├── public/                   Folder served by the web server
│   ├── index.php             Landing page
│   ├── register.php / login.php / logout.php
│   ├── dashboard.php         Overview of the day
│   ├── habits.php             Habits + weekly chart
│   ├── goals.php             Goals
│   ├── daily-checkins.php    Daily check-in
│   └── assets/               CSS (one file per page) and images
├── docs/                     Documentation
└── daymark.sql               Database export
```

Only `public/` should be reachable from the browser. Classes and settings live in `app/`.

## 2. How a page is built

Every page in `public/` follows the same pattern:

```
1. require bootstrap.php        → session + $pdo
2. requireLogin()               → not logged in? go to login.php
3. require the needed class     → e.g. habits.php
4. $model = new Habits($pdo)
5. Handle POST                  → switch ($_POST['action']) { create / delete / ... }
6. Get data                     → $model->getHabits($userid)
7. Show HTML                    → partials + data, text through htmlspecialchars()
```

Forms send a hidden field or button value called `action`. This way one page can handle several actions (create, delete, check off, edit).

## 3. Classes

| Class | Main methods |
| --- | --- |
| `Database` | `connect()` |
| `Auth` | `register()`, `loginUsers()`, `logout()` |
| `Habits` | `createHabit()`, `getHabits()`, `deleteHabit()`, `habitCompleted()` (check off / undo), `checkHabitCompleted()`, `getCompletedHabitCount()`, `getWeeklyHabitProgress()`, `isOwner()` |
| `Goals` | `createGoal()`, `editGoal()`, `getGoals()`, `deleteGoal()`, `getOverallProgress()`, `checkStatus()` |
| `dailyCheckin` | `createDailyCheckin()`, `getDailyCheckin()`, `getDailyCheckinAverages()` |

Every class receives the PDO connection through its constructor and stores it in `$this->pdo`.

## 4. Notifications

Classes add notifications to the session:

```php
$_SESSION['notifications'][] = ['type' => 'success', 'message' => 'Habit created successfully'];
```

The page shows the notifications and then removes them (`unset`). The `type` (`success`, `warning`, `error`) is used as a CSS class.

## 5. Charts

Charts are made with **Chart.js** (loaded from a CDN). The data comes from the database:

```
MariaDB → PDO query in a class → PHP array → json_encode() → <script> → Chart.js
```

Example: in `habits.php`, `getWeeklyHabitProgress()` counts the completed habits per day of the current week. That becomes a bar chart (Mon–Sun).

## 6. Pages

| Page | Content |
| --- | --- |
| Dashboard | Greeting based on the time of day, date, total goal progress, active and completed goals, today's habits (max. 4), today's check-in, check-in streak |
| Habits (`habits.php`) | Statistics, list of habits with a Mon–Sun week to check off, pop-up to add a habit (with icon), weekly chart |
| Goals | Statistics, filter (all / newest / oldest / active / completed), progress bar per goal, create, edit and delete through a pop-up |
| Daily check-in | Form with four scores and a note, averages, overview of earlier check-ins |

## 7. Style

- One general stylesheet (`global.css`) plus one stylesheet per page.
- Layout with flexbox.
- Icons as PNG/SVG in `public/assets/images/`. Fonts and icons from Google Fonts.
