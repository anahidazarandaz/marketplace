
# Submodule Architecture

## Overview

The **Avapardaz Software Lab** project follows a **modular architecture** in which most business features are implemented as independent **submodules**.

Each submodule represents a specific business domain such as:

- Product Management
- Inventory Management
- UI components
- Shared utilities

Submodules are designed to be **self-contained packages** that manage their own:

- controllers
- models
- views
- APIs
- database migrations
- documentation

This modular design improves:

- maintainability
- scalability
- developer productivity

Developers can work on different modules without interfering with unrelated parts of the system.

---

# Submodule Location

All feature modules are located inside the following directory:

```
subModules/
```

Example modules currently available in the project:

```
subModules/product_management
subModules/inventory
```

Each directory represents a **complete Yii2 module**.

Modules are registered in the application through the backend configuration:

```
backend/config/main.php
```

Example registration:

```
'modules' => [
    'product-management' => [
        'class' => '@subModules/product_management/src/Module',
    ],
],
```

The project defines an alias for accessing submodules:

```
@subModules
```

which maps to:

```
/subModules
```

This alias is configured in the application bootstrap configuration.

---

# Standard Submodule Structure

Each submodule follows a consistent structure so developers can easily navigate and understand any module in the system.

Typical structure:

```
subModules/module_name
│
├── src
│   ├── controllers
│   ├── models
│   ├── views
│   ├── api
│   ├── docs
│   ├── migrations
│   └── Module.php
│
├── .gitignore
├── composer.json
└── README.md
```

This structure keeps all feature-related code organized inside a single module.

---

# Root Level Files

Each module contains several files at the root level.

## composer.json

Each submodule has its own `composer.json`.

This file defines:

- package metadata
- autoload configuration
- dependencies (if needed)

Example autoload configuration:

```
"autoload": {
    "psr-4": {
        "subModules\\ProductManagement\\": "src/"
    }
}
```

After modifying autoload configuration, run:

```
composer dump-autoload
```

---

## README.md

Each module should include a `README.md` file describing:

- the purpose of the module
- its main features
- important architecture notes

This helps developers quickly understand the module.

---

# src Directory

The `src` directory contains the **core implementation of the module**.

All business logic, controllers, models, and views must live inside this directory.

---

# controllers

The `controllers` directory contains **web controllers** responsible for handling HTTP requests.

Controllers typically:

- receive requests
- validate inputs
- call services or models
- render views or return responses

Example:

```
src/controllers/ProductController.php
```

Controllers should remain **lightweight** and avoid containing heavy business logic.

---

# models

The `models` directory contains the module's **data models**.

These may include:

- ActiveRecord models
- form models
- search models
- domain models

Example:

```
src/models/Product.php
src/models/ProductSearch.php
```

Models are responsible for:

- defining validation rules
- representing database tables
- managing relationships
- interacting with the database

---

# views

The `views` directory contains **UI templates** rendered by controllers.

Example:

```
src/views/product/index.php
```

Views usually contain:

- HTML markup
- Yii helper functions
- UI widgets

The backend layout and sidebar are handled by the main application layout.

Modules only provide the content views.

---

# API Structure

Some modules provide **REST APIs** for external integrations or internal services.

API controllers are organized inside the `api` directory and usually follow a **versioned structure**.

Example:

```
src/api
└── v1
    ├── Module.php
    └── controllers
```

Versioning ensures that future API changes do not break existing integrations.

Example API route:

```
/api/v1/inventory/item
```

Each API version can have its own module configuration.

---

# Module.php

Every module must include a `Module.php` class.

Location:

```
src/Module.php
```

This class defines the Yii2 module configuration and is required for the framework to load the module.

Typical responsibilities include:

- defining the module namespace
- setting the controller namespace
- configuring module initialization
- registering internal components or API modules

Example namespace:

```
namespace subModules\ProductManagement;
```

---

# Migrations

Database migrations are stored inside the module:

```
src/migrations
```

Example:

```
src/migrations/m250120_101500_create_product_table.php
```

Migrations are used to:

- create database tables
- modify existing schema
- manage structural database changes

Run migrations using:

```
php yii migrate
```

Keeping migrations inside modules ensures that **database changes are tightly coupled with the module that owns them**.

---

# Module Documentation

Each module should include internal documentation inside:

```
src/docs
```

One of the most important documents is:

```
database.md
```

This file describes the **database structure of the module**.

It should include:

- table descriptions
- column definitions
- relationships
- indexes
- constraints

Example topics:

- Product table structure
- Inventory relationships
- foreign keys
- business rules

This documentation helps developers understand the database without inspecting migration files directly.

---

# Design Principles for Submodules

When developing modules, the following principles should be followed:

**Single Responsibility**

Each module should represent a **single business domain**.

**Loose Coupling**

Modules should remain independent and avoid unnecessary dependencies.

**Clear Boundaries**

All code related to a feature should remain inside its module.

**Consistent Structure**

Every module must follow the same folder structure.

---

# Summary

Submodules are the **core architectural building blocks** of the Avapardaz Software Lab backend.

Each module:

- encapsulates a specific feature
- contains its own controllers, models, and views
- manages its own migrations
- may expose versioned APIs
- includes internal documentation

This modular architecture allows the project to grow while remaining organized, scalable, and maintainable.

---

Next document:

**07-create-new-submodule.md**

This guide explains how developers can create and register a new module inside the system.
