# Development Environment

## Overview

Before contributing to the **Avapardaz Software Lab** project, developers must prepare a proper development environment.  
This environment allows you to run the backend application, test modules, execute database migrations, and implement new features safely on your local machine.

There are two supported approaches for running the project locally:

1. **Docker Environment (Recommended)**
2. **Local Development Environment**

The Docker approach is recommended because it ensures that all developers use the same environment configuration, reducing compatibility issues between different systems.

---

# System Requirements

Regardless of which setup method you choose, you should be familiar with the following technologies:

- PHP
- Composer
- MySQL
- Git
- Basic Yii2 Framework concepts

These technologies are essential for backend development within this project.

---

# Required Tools

The following tools must be installed on your system.

## PHP

The project is built using **PHP 8.1**.

Make sure your PHP version is compatible.

You can verify your installed version by running:

```
php -v
```

Expected output should be similar to:

```
PHP 8.1.x
```

---

## Composer

Composer is the dependency manager used to install and manage PHP packages.

Check if Composer is installed:

```
composer -v
```

If it is not installed, download it from:

```
https://getcomposer.org
```

Composer will be required to install Yii2 dependencies and module packages.

---

## MySQL

The application uses **MySQL** as its primary database.

You should have a running MySQL instance available locally or inside Docker.

Typical database tools you may use include:

- MySQL CLI
- phpMyAdmin
- DBeaver
- TablePlus
- MySQL Workbench

---

## Git

Git is required for version control and collaboration through the GitLab repository.

Check your installation:

```
git --version
```

If Git is not installed, download it from:

```
https://git-scm.com
```

---

# Method 1 — Docker (Recommended)

The recommended way to run the project is using **Docker**.

Docker allows the entire development environment to run inside containers, ensuring that every developer works with the same versions of PHP, MySQL, and other dependencies.

Advantages of using Docker:

- consistent environment across all developers
- no need to install PHP or MySQL locally
- easier onboarding for new developers
- isolated development environment
- simplified dependency management

The project repository contains a **Docker configuration** that prepares the backend environment automatically.

Typical workflow:

1. Clone the project repository

```
git clone https://git.abrsa.ir/AHSH/avapardaz-lab.git
```

2. Navigate to the project directory

```
cd avapardaz-lab
```

3. Start the Docker containers

```
docker compose up -d
```

4. Install project dependencies

```
composer install
```

After the containers start successfully, the backend application will be available through the configured local port.

Docker is the preferred option for most developers and interns working on this project.

---

# Method 2 — Local Development Environment

If Docker is not available, the project can also be run using a **local environment setup**.

In this method, all required services are installed directly on your machine.

Required components:

- PHP 8.1
- Composer
- MySQL
- Git
- Web server (Apache or Nginx)

Typical setup steps include:

1. Clone the project repository

```
git clone https://git.abrsa.ir/AHSH/avapardaz-lab.git
```

2. Enter the project directory

```
cd avapardaz-lab
```

3. Install dependencies

```
composer install
```

4. Configure database connection

Edit the database configuration inside the backend configuration files.

5. Run database migrations

```
php yii migrate
```

6. Start your web server

For example using PHP built-in server:

```
php -S localhost:8000
```

Then open the project in your browser.

---

# Choosing the Right Method

For most contributors, especially interns, **Docker is strongly recommended** because it eliminates environment inconsistencies and simplifies setup.

Local installation should only be used when Docker cannot be used for technical reasons.

---

# Next Step

Once your development environment is ready, continue with:

**05-running-project.md**

This section explains how to run the application, configure the system, and verify that everything works correctly.
