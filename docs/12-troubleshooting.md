# Troubleshooting Guide

## Overview

During development and project setup, developers may encounter various technical issues related to dependencies, database configuration, migrations, or the development environment.

This document provides solutions for the **most common problems** that may occur while working with the **Avapardaz Software Lab** project.

If you encounter a problem not covered in this guide, review the related documentation sections or consult with your team.

---

# Composer Installation Problems

Composer is required to install PHP dependencies used by the project. Problems during installation usually occur due to missing extensions, network restrictions, or incompatible PHP versions.

### Problem

Running:

```
composer install
```

results in dependency errors.

### Common Causes

- PHP version incompatibility
- missing PHP extensions
- corrupted composer cache
- dependency conflicts

### Solutions

1. Check PHP version

The project requires a compatible PHP version. Verify your version:

```
php -v
```

2. Install missing extensions

Some dependencies require specific PHP extensions such as:

```
php-mbstring
php-intl
php-pdo
php-openssl
```

3. Clear composer cache

```
composer clear-cache
```

4. Retry installation

```
composer install
```

If the problem persists, remove the vendor directory and reinstall dependencies:

```
rm -rf vendor
composer install
```

---

# Database Connection Errors

One of the most common issues during project setup is a failed database connection.

### Problem

Error message similar to:

```
SQLSTATE[HY000] [2002] Connection refused
```

or

```
Access denied for user
```

### Possible Causes

- incorrect database credentials
- database server not running
- incorrect host or port

### Solution

Verify the database configuration in:

```
backend/config/main-local.php
```

Example configuration:

```
'db' => [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=avapardaz_lab',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
]
```

Then ensure that the database service is running.

For example (Linux):

```
sudo service mysql start
```

or using Docker:

```
docker compose up -d
```

---

# Migration Conflicts

Database migrations are used to manage schema changes across the project.

Sometimes migration conflicts occur when multiple developers create migrations at the same time.

### Problem

Migration execution fails when running:

```
php yii migrate
```

Example error:

```
Base table already exists
```

### Possible Causes

- duplicate migrations
- migrations executed in a different order
- existing database schema conflicts

### Solutions

1. Check migration history:

```
php yii migrate/history
```

2. Rollback the last migration if necessary:

```
php yii migrate/down
```

3. Verify migration files inside the module:

```
subModules/module_name/migrations/
```

4. Ensure migration filenames follow the Yii convention:

```
mYYMMDD_HHMMSS_create_table_name.php
```

Example:

```
m250120_101500_create_product_table.php
```

This naming ensures migrations run in the correct order.

---

# Submodule Not Recognized

If a new module is created but cannot be accessed through the application, it usually means the module has not been registered correctly.

### Problem

Accessing a module route results in a **404 error**.

Example route:

```
/product-management/product/index
```

### Solution

Ensure the module is registered in:

```
backend/config/main.php
```

Example:

```
'modules' => [
    'product-management' => [
        'class' => '@subModules/product_management/src/Module',
    ],
],
```

Also verify that the alias for submodules exists:

```
'aliases' => [
    '@subModules' => '@backend/../subModules',
],
```

After configuration changes, clear caches if necessary.

---

# Sidebar Not Displaying Module Links

Sometimes a module is implemented correctly but does not appear in the backend sidebar.

### Possible Causes

- sidebar configuration missing the module entry
- incorrect route configuration
- frontend cache issues

### Solution

Verify that the module route is added to the sidebar configuration (usually inside the sidebar module).

Example:

```
[
    'label' => 'Inventory',
    'url' => ['/inventory/inventory/index'],
]
```

Also confirm that the module controller and route exist.

---

# Docker Environment Issues

If the project uses Docker, container configuration issues may occur.

### Problem

Containers fail to start.

Example command:

```
docker compose up
```

### Common Causes

- Docker service not running
- incorrect port configuration
- corrupted container cache

### Solutions

1. Restart Docker service.

2. Rebuild containers:

```
docker compose build
```

3. Start containers again:

```
docker compose up -d
```

4. If problems persist, remove existing containers and rebuild:

```
docker compose down
docker compose up --build
```

---

# Permission Errors (Linux / macOS)

Developers may encounter permission issues when running migrations or writing cache files.

### Problem

Error similar to:

```
Permission denied
```

### Solution

Set proper directory permissions for runtime and asset folders:

```
chmod -R 775 runtime
chmod -R 775 backend/web/assets
```

If necessary:

```
chown -R www-data:www-data .
```

---

# General Debugging Tips

When encountering unexpected issues, the following steps can help identify the cause.

Check application logs:

```
runtime/logs/app.log
```

Enable debug mode in the development environment.

Review recent commits to identify recent changes.

Ensure all dependencies are installed and the database is properly configured.

---

# Summary

Common issues during development usually fall into one of the following categories:

- Composer dependency problems
- database connection errors
- migration conflicts
- module configuration issues
- Docker environment problems
- file permission errors

Most problems can be resolved by checking configuration files, reviewing logs, and ensuring that the development environment is correctly set up.

If an issue cannot be resolved using this guide, consult your team or review the related project documentation.
