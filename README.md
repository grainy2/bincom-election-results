# Election Results Management System

A PHP and MySQL web application for viewing, aggregating and recording polling unit election results by ward and Local Government Area (LGA).

**[View the live demo](https://bincom-results.rf.gd)**

> The application runs on sample assessment data. The figures are not official election results.

## Screenshots

### Dashboard

![Election dashboard with navigation and system overview](screenshots/dashboard.png)

### Polling Units

![List of polling units in a selected LGA](screenshots/polling-units.png)

### Polling Unit Results

![Vote totals by party for one polling unit](screenshots/polling-unit-results.png)

### LGA Results

![Aggregated vote totals by party for an LGA](screenshots/lga-results.png)

## Features

- **Polling unit results:** browse the polling units in an LGA and view the votes each party received.
- **LGA aggregation:** total the votes per party across all polling units in an LGA.
- **Polling unit registration:** add a polling unit and record votes for nine parties.
- **Transactional saves:** a polling unit and its results are written together or not at all.
- **Input handling:** PDO prepared statements for user input and server-side validation of submissions.
- **Empty states:** clear messages when there are no polling units or results.

## Technologies

| Area | Tools |
|---|---|
| Backend | PHP with PDO |
| Database | MySQL |
| Frontend | HTML5, CSS3 |
| Local development | XAMPP |
| Hosting | InfinityFree |

## Project Structure

```text
.
├── index.php              # Dashboard and LGA selection
├── polling_units.php      # Polling units in an LGA
├── results.php            # Results for one polling unit
├── lga_results.php        # Aggregated LGA results
├── add_polling_unit.php   # Registration form
├── save_polling_unit.php  # Validates and saves submissions
├── locations.php          # Standalone list of 10 polling unit locations (not linked in the UI)
├── db.php                 # Database connection
├── style.css              # Styling
├── screenshots/           # README images
├── .env.example           # Configuration template
└── .gitignore
```

## Local Installation

**Requirements:** [XAMPP](https://www.apachefriends.org/) (or any Apache, PHP and MySQL setup) and Git.

1. Clone the repository into XAMPP's `htdocs` directory:

   ```bash
   cd path/to/xampp/htdocs
   git clone https://github.com/grainy2/bincom-election-results.git bincom
   ```

2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. In phpMyAdmin, create a database named `bincomphptest`.
4. Import the assessment SQL dump. It is **not included** in this repository.
5. Configure the database connection (see below).
6. Open <http://localhost/bincom/>.

## Database Configuration

Copy the template to create your `.env` file:

```bash
cd bincom
cp .env.example .env
```

| Variable | Description | XAMPP default |
|---|---|---|
| `DB_HOST` | Database server | `localhost` |
| `DB_NAME` | Database name | `bincomphptest` |
| `DB_USER` | Database user | `root` |
| `DB_PASS` | Database password | empty |

`db.php` looks for `.env` in the project directory first, then in its parent directory.

The application uses these tables and columns:

| Table | Columns used |
|---|---|
| `lga` | `lga_id`, `lga_name` |
| `ward` | `uniqueid`, `ward_id`, `ward_name`, `lga_id` |
| `polling_unit` | `uniqueid`, `polling_unit_id`, `ward_id`, `lga_id`, `uniquewardid`, `polling_unit_name`, `entered_by_user`, `date_entered`, `user_ip_address` |
| `party` | `partyid`, `partyname` |
| `announced_pu_results` | `polling_unit_uniqueid`, `party_abbreviation`, `party_score`, `entered_by_user`, `date_entered`, `user_ip_address` |

## Security

- **Never commit `.env`.** It holds database credentials and is excluded by `.gitignore`. Only `.env.example`, which contains local placeholders, belongs in Git.
- On a web server, keep `.env` outside the public web root where the host allows it, or block web access to it.
- If a real password is ever committed, change it immediately. Deleting the file does not remove it from Git history.

## Known Limitations

This is an assessment project and is not ready for real election data:

- There is no authentication, so any visitor can register a polling unit. The "Administrator" label is visual only.
- The registration form has no CSRF protection.

## Author

**Abdul**, Software Engineering student at Nile University of Nigeria, Abuja.
GitHub: [@grainy2](https://github.com/grainy2)
