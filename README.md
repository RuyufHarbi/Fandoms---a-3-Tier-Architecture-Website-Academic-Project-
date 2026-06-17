  <img width="500" height="200" alt="Screenshot 2026-06-17 054814" src="https://github.com/user-attachments/assets/bc111d33-6c00-4848-a446-25c6e788a789" />


# ꕥ Fandoms - Video Game Information Portal ꕥ

Welcome to **Fandoms**, a full-stack, database-driven web application designed as an academic project to explore, catalog, and review video games. This platform features a dynamic CRUD system allowing users to view, add, edit, and delete game information, alongside a modular authentication framework.

---

## Key Features

* **Complete CRUD Operations:** Dynamically browse a chronological catalog of video games directly from a MySQL database, with built-in functionality to add new entries, edit details, or remove records.
* **Relational Database Integration:** Backed by a relational database model to manage and safely authenticate user accounts and preserve structured game metadata.
* **Modular Codebase:** Leverages reusable UI elements (`header.php` and `footer.php`) across pages to maintain layout architecture consistency.
* **Dynamic Frontend UI:** Features a custom CSS layout design and a JavaScript-driven image/review showcase slider on the homepage.
* **User Accounts Access:** Includes a client-side routing workflow facilitating user registration and secure mock login criteria mapping.

---

##  Tech Stack

* **Backend:** PHP 8.x
* **Database:** MySQL (Object-Oriented via `mysqli`)
* **Frontend:** HTML5, CSS3, Vanilla JavaScript
* **Fonts:** Google Fonts (Poppins family)

---

##  Project Architecture & Components

The application is structured into modular components targeting independent functionalities:

###  Core Architecture & Assets
* `db_connect.php`: Instantiates the global object-oriented MySQL connection string (`localhost`, user: `root`, DB: `fandomsdb`).
* `header.php`: Central global navigation wrapper mapping links between pages (Home, Login, About Us, Explore).
* `footer.php`: Global copyright layout module injected down standard sections.
* `style.css`: Visual styling sheets managing the consistent color themes, typography, and card layouts.
* `fandomS.js`: Frontend script governing interactive animations and home view sliders.
* `images/`: Resource folder containing graphic assets and background configurations.

###  Game Management Portal
* `GameInfo.php`: Queries and processes the primary card-grid system presenting game data (Developer, Release Date, Genre, Platforms, Bulleted Highlights) ordered by release timeliness.
* `add_game.php`: Captures submitted application payloads and safely executes an abstract SQL prepared statement (`INSERT INTO games...`).
* `edit_game.php`: Combines conditional HTTP GET parameters to fetch pre-existing fields into editable formats and updates records via postback processing (`UPDATE games...`).
* `delete_game.php`: Safe truncation routing accepting POST identifiers to drop rows via dynamic bound database transactions (`DELETE FROM games...`).

### User Experience & Authentication
* `Game HomePage.php`: Splash entry landing page showing dynamic graphic components and localized static site review sliders.
* `LogIn.php`: Handles user profile queries by running matching logic comparisons across standard table indexes (`SELECT * FROM users...`).
* `register.php`: Endpoint presentation view capturing credentials for new profile signups.

---

##  Local Database Initialization

To deploy this project locally, ensure you have an environment stack like XAMPP, WAMP, or MAMP configured.

1. Launch your local MySQL server management interface (e.g., `phpMyAdmin`).
2. Create a new database named exactly `fandomsdb`.
3. Import your provided `fandomsdb.sql` database backup file directly, or run the following schema execution code:

```sql
CREATE DATABASE IF NOT EXISTS fandomsdb;
USE fandomsdb;

-- 1. Games Table Architecture
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    developer VARCHAR(255) NOT NULL,
    release_date DATE NOT NULL,
    genre VARCHAR(100) NOT NULL,
    platforms VARCHAR(255) NOT NULL,
    highlights TEXT NOT NULL
);

-- 2. Users Access Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
