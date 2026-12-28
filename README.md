# Election Results Management System

A PHP and MySQL web application for viewing, aggregating, and recording Nigerian election results.

## Live Demo

https://bincom-results.rf.gd

## Features

- **Polling Unit Results:** View announced election results for individual polling units.
- **LGA Aggregation:** Calculate total votes per political party across polling units within a selected Local Government Area.
- **Polling Unit Registration:** Register new polling units and record votes for all nine political parties.
- **Empty States:** Display appropriate messages when election results are unavailable.

## Technologies

- PHP
- MySQL
- HTML5
- CSS3
- PDO
- XAMPP

## Project Structure

| File | Description |
|---|---|
| `index.php` | Main dashboard |
| `db.php` | Database connection |
| `polling_units.php` | Lists polling units by LGA |
| `results.php` | Displays individual polling unit results |
| `lga_results.php` | Calculates aggregated LGA results |
| `add_polling_unit.php` | Polling unit registration form |
| `save_polling_unit.php` | Saves polling units and election results |
| `locations.php` | Displays polling unit locations |
| `style.css` | Application styling |

## Local Installation

1. Install XAMPP.
2. Clone this repository into your `htdocs` directory.
3. Start Apache and MySQL.
4. Create a MySQL database named `bincomphptest`.
5. Import the provided assessment database SQL dump.
6. Create a `.env` file in the project directory.

Add your local database configuration:

```env
DB_HOST=localhost
DB_NAME=bincomphptest
DB_USER=root
DB_PASS=""
```

7. Open the application:

`http://localhost/bincom/`

## Environment Configuration

Database credentials are stored in `.env` rather than hardcoded into application files.

The `.env` file is excluded from Git using `.gitignore`.

Never commit database passwords or other sensitive credentials.

## Author

Abdul
