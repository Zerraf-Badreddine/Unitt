# Unitt Project

Welcome to the Unitt project repository. This document provides essential information for setting up and configuring the Unitt platform, including database connection setup, SQL backup instructions, and configuration details.

## SQL Backup and Configuration Instructions

### SQL Backup Information

This repository contains a MySQL database backup created using the **Google Cloud SQL Backup Feature**. The backup has been tested and verified to work successfully with **phpMyAdmin**, with the following considerations:

#### MySQL Version Compatibility

- The backup was tested with **MySQL version 8.0.31**. Older versions of MySQL may not be fully compatible.
- To ensure compatibility, we recommend updating your MySQL version to 8.0.31 if you are using phpMyAdmin. This can be achieved by following [this tutorial](https://azibyaqoob.com/how-to-change-mariadb-to-mysql-in-xampp/#:~:text=You%20can%20easily%20replace%20MariaDB,the%20help%20of%20this%20tutorial.&text=New%20XAMPP%20comes%20with%20MariaDB,MariaDB%20with%20MySQL%20in%20XAMPP).

#### Import Recommendation

- We suggest using **MySQL Workbench** to import the backup since it was tested and it worked seamlessly.

#### Safety Verification

- The backup file has been scanned for potential threats using VirusTotal and confirmed safe. You can view the detailed safety report [here](https://www.virustotal.com/gui/file/959e510da09bffa86733016868c054b29644db65fdb49dfc2db6ed8522301b9d).

### Navbar Configuration

For the **navbar functionality** within the website, ensure the `BASE_URL` variable in the `config.php` file is correctly set to match your server's root path.

#### Default Configuration

By default, the `BASE_URL` is set to:

```php
<?php
// config.php

define('BASE_URL', '/Unitt/public');
```

#### Updating the `BASE_URL`

If your server's root path differs, update the `BASE_URL` variable accordingly. For example:

```php
<?php
// config.php

define('BASE_URL', '/YourProjectRoot/public');
```

Replace `/YourProjectRoot` with the actual root path of your project.

#### Additional Notes

This configuration ensures that the navbar can correctly link to all sections of the website.

## Database Connection Setup

To run the Unitt project, you need to create two database connection files in the specified locations:

### 1. `conn.php` in `/Unitt/dashboard`

This file establishes a connection to your MySQL database using the following format:

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '123');
define('DB_NAME', 'unitt_db');

function getDbConnection() {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        error_log("Connection failed: " . $e->getMessage());
        return null;
    }
}
```

### 2. `db_connection.php` in `/Unitt/private`

This file facilitates database interactions using the following format:

```php
<?php
$host = "localhost"; // Database IP address
$username = "root"; // Database username
$password = "123"; // Database password
$dbname = "unitt_db"; // Replace with your database name (optional)

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
```

## Disclaimer

While the backup has been tested and confirmed to work with MySQL version 8.0.31 and phpMyAdmin, we do not guarantee compatibility with older versions of MySQL. Ensure your environment matches the suggested configurations to avoid issues.

If you encounter any issues or have further questions, feel free to use AI tools or consult relevant documentation for assistance.

---

For more detailed instructions and troubleshooting, please refer to the documentation or contact support.

