People Management System

Author: Rodrigo Marchi Gonella

Simple project (PHP + MySQL) for CRUD of people. Structure designed for deployment on shared hosting (e.g., Hostinger).

Structure

public/ → public files (index.html, app.js, styles.css)

api/ → router and handlers (index.php, pessoas.php)

lib/ → PDO factory (db.php)

config/ → config.example.php (rename to config.php)

sql/ → schema.sql (creates DB + 3 records)

Installation (summary)

Create the subdomain gestao pointing to the folder where the public/ content will be located (e.g., public_html/gestao).

Upload all project files to the server.

Create a MySQL database in the hosting panel and import sql/schema.sql via phpMyAdmin.

Copy config/config.example.php → config/config.php and fill in the credentials.

Adjust the PHP version to 8.0 / 8.1 if necessary.


Security and deployment notes

Protect config/config.php with proper file permissions.

In production, restrict CORS to only the required domain.

Enable ext-pdo_mysql in PHP if a connection error occurs.
