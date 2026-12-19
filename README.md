# Lost & Found – Campus Lost and Found System

A simple campus lost-and-found reporting system built with HTML, CSS, JavaScript, PHP, and MySQL.

## Project files

- `index.html` – displays, searches, and filters lost/found reports.
- `add.html` – form for submitting a lost/found report.
- `style.css` – page styling.
- `config.php` – PHP database connection and JSON response helper.
- `database.sql` – creates the database/table and inserts sample reports.
- `api/get_reports.php` – returns reports for the listing page.
- `api/add_report.php` – validates and saves a new report.

## Run locally with XAMPP

1. Copy the `LostFound` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Open `http://localhost/LostFound/index.html`.

The default `config.php` connection uses `localhost`, database `lost_and_found`, username `root`, and an empty password. Update these values if your local MySQL setup is different.

## Important

GitHub stores and displays the project source code, but GitHub Pages does not run PHP or MySQL. This repository link is for viewing/downloading the code. To make the application available online, deploy it to a PHP/MySQL hosting service and configure the database connection there.
