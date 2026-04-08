# Running the Project

## Overview

After preparing the development environment, the next step is to **download, configure, and run the Avapardaz Software Lab project locally**.

This guide walks through the standard setup process used by developers and interns to start the backend application.

The process consists of the following steps:

1. Clone the project repository
2. Install project dependencies
3. Configure the application
4. Run database migrations
5. Start the project

Following these steps ensures that the application is correctly installed and ready for development.

---

# 1. Clone the Repository

First, clone the project from the company GitLab server.

```
git clone https://git.abrsa.ir/AHSH/avapardaz-lab.git
```

After cloning, navigate to the project directory:

```
cd avapardaz-lab
```

This repository contains the backend application, shared components, submodules, and project documentation.

---

# 2. Install Dependencies

The project uses **Composer** to manage PHP dependencies.

Run the following command to install all required packages:

```
composer install
```

Composer will automatically download and install the necessary libraries defined in the project's `composer.json`.

This step installs important dependencies including:

- Yii2 framework
- Yii2 extensions
- supporting libraries required by the application

After the installation completes, the `vendor/` directory will be created.

---

# 3. Configure the Application

Before running the application, some configuration files must be prepared.

Configuration files are typically located in:

```
backend/config/
common/config/
```

Some environments may require local configuration files such as:

```
main-local.php
params-local.php
```

These files usually contain environment‑specific settings, including:

- database connection
- application parameters
- environment variables

Example database configuration:

```
'db' => [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=avapardaz',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
],
```

Make sure your database credentials match your local setup.

---

# 4. Run Database Migrations

After configuring the database connection, the database schema must be created using **Yii2 migrations**.

Run the following command:

```
php yii migrate
```

This command will:

- create required tables
- apply schema changes
- prepare the database for the application

Migrations allow the project to maintain a **version-controlled database structure**.

If new modules are added later, additional migrations may need to be executed.

---

# 5. Run the Application

Once everything is installed and configured, the project can be started.

If using Docker, ensure the containers are running.

If running locally, you can use the PHP built-in server:

```
php -S localhost:8000 -t backend/web
```

Then open the application in your browser:

```
http://localhost:8000
```

If the setup is correct, the backend application should load successfully.

---

# Verifying the Installation

After running the project, verify the following:

- the application loads without errors
- database tables are created
- modules are accessible
- logs do not contain critical errors

If you encounter issues, check:

- database connection
- migration status
- PHP version compatibility
- Composer installation

---

# Next Step

Once the project is running successfully, the next step is to understand how **modules are structured inside the system**.

Continue with:

**06-submodule-architecture.md**

This section explains how modules work and how features are organized inside the `subModules` directory.
