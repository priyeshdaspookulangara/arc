# ARCA ERP API

This is a modular ERP API system built with pure PHP and MySQLi.

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/arca-erp.git
   ```
2. **Import the database:**
   - Create a new database named `arca` in your MySQL server.
   - Import the SQL files from the `arca/modules/*/sql` directories.
3. **Configure the database:**
   - Open `arca/config/database.php` and update the database credentials.
4. **Install dependencies:**
   ```bash
   php composer.phar install
   ```
5. **Run the application:**
   - Use a web server like Apache or Nginx and point the document root to the `arca/public` directory.

## API Documentation

The API documentation can be found in the `API_DOCUMENTATION.md` file.

## Postman Collection

A Postman collection is available in the `ARCA_ERP.postman_collection.json` file.
