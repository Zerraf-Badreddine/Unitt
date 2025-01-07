# README: SQL Backup and Configuration Instructions

## SQL Backup Information

This repository contains a MySQL database backup created using **MySQL Workbench**. The backup has been tested and verified to work successfully with **phpMyAdmin**, but with the following considerations:

### MySQL Version Compatibility
- The backup was tested with **MySQL version 8.0.31**. Older versions of MySQL may not be fully compatible.
- To ensure compatibility, we recommend updating your MySQL version to 8.0.31 if you are using phpMyAdmin. This can be achieved by following [this tutorial](https://azibyaqoob.com/how-to-change-mariadb-to-mysql-in-xampp/#:~:text=You%20can%20easily%20replace%20MariaDB,the%20help%20of%20this%20tutorial.&text=New%20XAMPP%20comes%20with%20MariaDB,MariaDB%20with%20MySQL%20in%20XAMPP).

#### About the Tutorial
- Although the tutorial is intended for replacing MariaDB with MySQL in XAMPP, it can also be used to update the MySQL version in phpMyAdmin.
- This update is necessary because the default MariaDB version in XAMPP may not be compatible with some database providers (e.g., Google Cloud which was the main provider for our probject database).
- Follow the tutorial carefully and resolve any errors encountered during the process. For instance:
  - Issues with the **controller user for phpMyAdmin** can be fixed by recreating the user.
  - Other problems can be resolved with the help of AI tools like ChatGPT.

### Import Recommendation
- We suggest using **MySQL Workbench** to import the backup since it was originally created using this tool. The backup has been tested with MySQL Workbench and is confirmed to work seamlessly.

### Safety Verification
- The backup file has been scanned for potential threats using VirusTotal and confirmed safe. You can view the detailed safety report [here](https://www.virustotal.com/gui/file/ca215c2e14457607cab9e67b05e75a345167d857c64b81ad7b4efdccfbb45dd7).

## Navbar Configuration

For the **navbar functionality** within the website, ensure the `BASE_URL` variable in the `config.php` file is correctly set to match your server's root path. 

### Default Configuration
- By default, the `BASE_URL` is set to:
  ```php
  /Unitt/public
  ```

### Updating the `BASE_URL`
- If your server's root path differs, update the `BASE_URL` variable accordingly. For example:
  ```php
  define('BASE_URL', '/YourProjectRoot/public');
  ```
  Replace `/YourProjectRoot` with the actual root path of your project.

### Additional Notes
- This configuration ensures that the navbar can correctly link to all sections of the website.

## Disclaimer
- While the backup has been tested and confirmed to work with MySQL version 8.0.31 and phpMyAdmin, we do not guarantee compatibility with older versions of MySQL.
- Ensure your environment matches the suggested configurations to avoid issues.

---

If you encounter any issues or have further questions, feel free to use AI tools or consult relevant documentation for assistance.

