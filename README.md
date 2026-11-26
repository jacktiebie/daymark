# Daymark

Daymark is a personal web application for tracking your goals, habits and daily progress.

The project is built with **PHP, MySQL/MariaDB, HTML, CSS and JavaScript**. It uses **Object-Oriented Programming (OOP)** and a database to store each user's data.

## What can you do with Daymark?

With Daymark you can:

* 🎯 Create and track personal goals
* ✅ Create habits and check them off per day
* 📊 See your progress on a dashboard and in charts
* 📝 Fill in daily check-ins
* 😊 Track your mood and energy
* 😴 Track your sleep and productivity
* 🔐 Log in and manage your own data

## Technologies

* **PHP** – Backend and application logic
* **MySQL / MariaDB** – Database
* **HTML** – Page structure
* **CSS** – Styling and layout
* **JavaScript** – Interactive parts (pop-ups)
* **Chart.js** – Charts
* **PDO** – Database connection
* **OOP** – Classes and methods for the PHP application

## Installation (local)

1. Install [XAMPP](https://www.apachefriends.org/) and start **MySQL**.
2. In phpMyAdmin, create a database called `daymark` and import `daymark.sql`.
3. If needed, change the login details in `app/classes/database.php` (default: `root` without a password).
4. Start the PHP server from the `public` folder:

   ```bash
   cd public
   C:\xampp\php\php.exe -S localhost:8000
   ```

5. Open <http://localhost:8000> and create an account.

## Project structure

```
app/          Classes (OOP), bootstrap and reusable partials
public/       Pages, CSS and images (the folder served by the web server)
docs/         Documentation: concept, requirements, design, database, development log, testing, reflection
daymark.sql   Database export
```

More details are in [docs/03-design.md](docs/03-design.md) and [docs/04-database.md](docs/04-database.md).

## Database

Daymark uses a relational database. The main tables are:

* `users` – user accounts
* `goals` – personal goals and progress
* `habits` – habits
* `habit_logs` – the days on which a habit was done
* `daily_checkins` – daily check-ins and results

The tables are linked to a user through `user_id`, so every user only manages their own data.

## What did I learn?

While building Daymark I learned how to:

* Build a PHP application with **OOP**
* Work with **classes and methods**
* Connect a PHP application to a database
* Write and run SQL queries
* Communicate with a database using **PDO**
* Store and retrieve user data
* Use sessions for logging in and user data
* Build CRUD features
* Design a database with relationships between tables
* Show data from the database in a chart (PHP → JSON → Chart.js)
* Protect user data (login check, owner check, `htmlspecialchars`)

## To do

Daymark is **still in development**. I'm still extending and improving the application. Things I still want to do:

* 📈 Add a chart to the dashboard and more statistics
* ✏️ Make habits editable
* 🗄️ Add foreign keys and unique constraints to the database
* 🎨 Improve the design and user experience
* 📊 Give more insight into the user's progress
* 🔔 Extend the notifications
* ⚙️ Optimise different parts of the application

I want to keep extending this project and use it to grow my knowledge of **PHP, OOP, databases and web development**.
