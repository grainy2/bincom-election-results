# Election Results Management System

A PHP and MySQL web application developed to manage and display Nigerian election results.

## Features

1. **Polling Unit Results:** View announced election results for individual polling units.
2. **LGA Results:** Calculate total votes per political party across polling units within a selected Local Government Area.
3. **Register Polling Units:** Add new polling units and record votes for all nine political parties.

## Technologies Used

- PHP
- MySQL
- HTML
- XAMPP
- PDO

## Installation

1. Install and start Apache and MySQL using XAMPP.
2. Clone this repository into your `htdocs` directory.
3. Open phpMyAdmin.
4. Create a database named `bincomphptest`.
5. Import the provided `bincom_test.sql` database file.
6. Configure your database connection in `db.php`.
7. Visit `http://localhost/bincom/` in your browser.

## Project Structure

- `db.php` — Database connection.
- `index.php` — Main application page.
- `polling_units.php` — Displays polling units by LGA.
- `results.php` — Displays individual polling unit results.
- `lga_results.php` — Calculates aggregated LGA results.
- `add_polling_unit.php` — New polling unit registration form.
- `save_polling_unit.php` — Saves polling units and their election results.
- `locations.php` — Displays polling unit locations.

## Author

Abdul