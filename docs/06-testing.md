# Testing – Daymark

Manual tests in the browser. For each test: what I do (input), what should happen (expected), what happened (actual) and the result.

Result: **PASS**, **FAIL** or **TODO** (not tested yet).

## Account

### T-01: Log in with a wrong password (FR-02)

- **Input:** email `test@test.nl`, password `wrong`
- **Expected:** the user gets an error message and is not logged in.
- **Actual:** an error message is shown.
- **Result:** PASS

### T-02: Log in with the correct password (FR-02)

- **Input:** existing account with the correct password
- **Expected:** the user lands on the dashboard and sees "Welcome <first name>".
- **Actual:**
- **Result:** TODO

### T-03: Sign up with an invalid email address (FR-01)

- **Input:** email `test@`
- **Expected:** error message, no account is created.
- **Actual:**
- **Result:** TODO

### T-04: Open a page without logging in (FR-04)

- **Input:** log out, then open `dashboard.php`, `habits.php`, `goals.php` and `daily-checkins.php`
- **Expected:** every page redirects the user to `login.php`.
- **Actual:**
- **Result:** TODO

## Habits

### T-05: Create a habit (FR-07)

- **Input:** title "Drink water", frequency 7, icon Water
- **Expected:** message "Habit created successfully", the habit appears in the list.
- **Actual:**
- **Result:** TODO

### T-06: Habit with a frequency that is too high (FR-07)

- **Input:** frequency 8
- **Expected:** message "Frequency is too high (max 7 per week)", no habit is created.
- **Actual:**
- **Result:** TODO

### T-07: Check off a habit and undo it (FR-08)

- **Input:** click today's circle, then click it again
- **Expected:** first the circle turns green (log created), then grey again (log deleted).
- **Actual:**
- **Result:** TODO

### T-08: Delete another user's habit (NFR-01)

- **Input:** use the browser devtools to change the hidden `habit_id` of the delete form to the ID of another user's habit, then submit
- **Expected:** message "Habit not found", the other user's habit still exists.
- **Actual:**
- **Result:** TODO

### T-09: HTML in a title (NFR-03)

- **Input:** habit or goal with the title `<b>test</b>`
- **Expected:** the text `<b>test</b>` is shown literally, not in bold.
- **Actual:**
- **Result:** TODO

### T-10: Weekly chart (FR-11)

- **Input:** check off two habits on Monday
- **Expected:** Monday's bar shows 2.
- **Actual:**
- **Result:** TODO

## Goals

### T-11: Goal with current greater than target (FR-13)

- **Input:** target 10, current 15
- **Expected:** warning "Current value is greater than target", no goal is saved.
- **Actual:**
- **Result:** TODO

### T-12: Goal with a due date in the past (FR-13)

- **Input:** due date yesterday
- **Expected:** warning "Due date cannot be in the past".
- **Actual:**
- **Result:** TODO

### T-13: Edit a goal (FR-14)

- **Input:** click "edit", change the current value and save
- **Expected:** message "Goal updated successfully", the progress bar is updated.
- **Actual:**
- **Result:** TODO

### T-14: Filter goals (FR-16)

- **Input:** filter "Completed"
- **Expected:** only completed goals are shown.
- **Actual:**
- **Result:** TODO

## Daily check-ins and dashboard

### T-15: Fill in a check-in (FR-18)

- **Input:** all scores 4, with a note
- **Expected:** the check-in appears in the overview with overall day 4. The dashboard shows today's check-in.
- **Actual:**
- **Result:** TODO

### T-16: Streak (FR-20)

- **Input:** a check-in yesterday and today
- **Expected:** the dashboard shows a streak of 2 days.
- **Actual:**
- **Result:** TODO

### T-17: Link to the check-in from the dashboard (FR-05)

- **Input:** no check-in today yet, click "Go to Daily Check-in"
- **Expected:** `daily-checkins.php` opens.
- **Actual:** the link points to `dailyCheckin.php`, which does not exist.
- **Result:** FAIL (found during code review on 26-11-2026, not fixed yet)
