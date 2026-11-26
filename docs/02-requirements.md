# Requirements – Daymark

## 1. Problem

Many people have personal goals and habits they want to improve, but they don't have a clear overview of their progress. This makes it hard to see what is going well, what needs improvement and whether personal goals are actually being reached.

Daymark gives users insight into their goals, habits and daily progress in one place.

## 2. Product goal

The goal of Daymark is to help users keep track of their personal goals and habits.

The user can, among other things:

* create and track personal goals;
* track habits;
* fill in daily check-ins;
* view their own progress;
* look back at earlier results.

The product should stay simple and clear, so the user can find and change the most important information without much explanation.

## 3. Target audience

Daymark is aimed at people who are actively working on personal development and want to track their daily habits and goals.

The main target audience consists of users who:

* want to set personal goals;
* want to track their progress;
* want to build new habits;
* want more insight into their daily performance;
* need one simple overview instead of several separate apps or notes.

## 4. User needs

The problem and the target audience lead to the following needs:

* The user wants to create an account easily.
* The user wants to log in securely.
* The user wants to create and edit personal goals.
* The user wants to see how much progress has been made.
* The user wants to track daily habits.
* The user wants to fill in daily check-ins.
* The user wants to see important information on one dashboard.
* The user wants a clear and simple interface.

## 5. Functional requirements

Status: ✅ = done, 🟡 = partly done, ⏳ = not built yet.

### Account

| ID | Requirement | Status |
| --- | --- | --- |
| FR-01 | The user can create an account (the password is stored hashed). | ✅ |
| FR-02 | The user can log in with email and password. | ✅ |
| FR-03 | The user can log out. | ✅ |
| FR-04 | Pages with personal data can only be opened after logging in. | ✅ |

### Dashboard

| ID | Requirement | Status |
| --- | --- | --- |
| FR-05 | After logging in, the user sees a dashboard with an overview of their goals, today's habits, check-in and streak. | 🟡 (the check-in card still has a bug) |
| FR-06 | The dashboard shows a progress chart. | ⏳ |

### Habits

| ID | Requirement | Status |
| --- | --- | --- |
| FR-07 | The user can create a habit with a title, description, frequency (1–7 times per week) and icon. | ✅ |
| FR-08 | The user can check off a habit for each day of the current week and undo it. | ✅ |
| FR-09 | The user can delete a habit. | ✅ |
| FR-10 | The user can edit a habit. | ⏳ |
| FR-11 | The user sees a weekly chart with the number of completed habits per day. | ✅ |
| FR-12 | The user sees per habit how often it was done this week compared to its frequency (e.g. 3 / 4). | ⏳ |

### Goals

| ID | Requirement | Status |
| --- | --- | --- |
| FR-13 | The user can create a goal with a target value, current value, unit and due date. | ✅ |
| FR-14 | The user can edit a goal. | ✅ |
| FR-15 | The user can delete a goal. | ✅ |
| FR-16 | The user can filter goals (all, newest, oldest, active, completed). | ✅ |
| FR-17 | The user sees the progress percentage per goal and in total. | ✅ |

### Daily check-ins

| ID | Requirement | Status |
| --- | --- | --- |
| FR-18 | The user can fill in a daily check-in (mood, energy, productivity, sleep, note). | ✅ |
| FR-19 | The user sees earlier check-ins and the averages. | ✅ |
| FR-20 | The user sees a streak of consecutive days with a check-in. | ✅ |

### To-Do (from the first version of the requirements)

| ID | Requirement | Status |
| --- | --- | --- |
| FR-21 | The user can create, edit and delete a To-Do. | ⏳ (no table or class yet) |

## 6. Non-functional requirements

| ID | Requirement |
| --- | --- |
| NFR-01 | User data is kept separate: every query filters on the logged-in user, and only your own data can be deleted or edited. |
| NFR-02 | All database queries use prepared statements. |
| NFR-03 | Text entered by users is shown with `htmlspecialchars()` (protection against XSS). |
| NFR-04 | Passwords are stored with `password_hash()` and checked with `password_verify()`. |
| NFR-05 | The user gets a clear message after a success or an error. |

## 7. Product characteristics

The product should:

* be clear;
* be easy to use;
* keep personal data separate per user;
* have clear navigation;
* show progress visually;
* be suitable for daily use.

## 8. Priorities

The most important features for the MVP are:

1. Signing up and logging in
2. Storing personal data
3. Managing goals and habits
4. Dashboard
5. Viewing progress
6. Showing statistics with charts (Chart.js, with data from the database through PHP)

Later, more features can be added, such as more detailed statistics, To-Dos and more personalisation.
