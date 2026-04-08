# Project Structure

## Overview

The Avapardaz Software Lab repository is organized to support a **modular backend architecture** while keeping the core infrastructure separated from business features.

The project is structured so that:

- core framework configuration remains centralized
- shared functionality is reusable
- business features are developed as independent modules
- documentation is maintained alongside the codebase

At the root level, the most important directories are:

```
backend/
common/
subModules/
docs/
```

Each of these directories has a specific responsibility within the system architecture.

---

# Root Directory Structure

## backend/

The `backend` directory contains the **main backend application** built on the Yii2 framework.

This layer is responsible for:

- application configuration
- request handling
- routing
- controllers used by the main application
- bootstrapping components
- integrating submodules into the system

Typical contents inside this directory include:

- application configuration files
- controllers for core routes
- assets and layouts
- bootstrap components
- entry scripts

Examples:

```
backend/
 ├── config/
 ├── controllers/
 ├── assets/
 ├── models/
 └── views/
```

The backend application acts as the **central runtime environment** where all modules and services are executed.

---

## common/

The `common` directory contains **shared components used across the entire system**.

This layer is intended for code that is **not specific to a single module**, but instead is reused by multiple parts of the application.

Typical responsibilities include:

- shared models
- helper classes
- base classes
- utilities
- common services
- shared configuration

Examples of what belongs here:

- reusable helper classes
- base ActiveRecord models
- shared traits
- cross‑module utilities

By placing shared logic in `common`, the system avoids code duplication and keeps modules focused on their own domain.

---

## subModules/

The `subModules` directory is the **core of the modular architecture** of the project.

Each business feature of the system is implemented as an **independent submodule** located inside this directory.

Every module encapsulates its own:

- controllers
- models
- services
- repositories
- migrations
- API endpoints
- views
- configuration

This structure allows developers to work on features independently without interfering with other parts of the system.

Typical module structure:

```
subModules/module_name
 ├── src
 │   ├── controllers
 │   ├── models
 │   └── views
 │   ├── api
 │   ├── docs
 │   ├── migrations
 │   └── Module.php
 ├── .gitignore
 ├── composer.json
 └── README.md
```

Advantages of this approach:

- clear separation of features
- easier maintenance
- independent development
- scalable architecture

When new features are implemented, they are typically added as **new modules inside this directory**.

---

# Example Submodules

Several modules already exist in the project to demonstrate how the architecture works.

## sidebar

The `sidebar` module provides **UI navigation components** used in the backend interface.

Its responsibility is to manage:

- sidebar menu structure
- navigation items
- module links

Modules can integrate with the sidebar to expose their features through the application's navigation system.

---

## hesabro-helpers

This module contains **helper utilities and shared functionality** used by other modules.

Examples include:

- reusable helper functions
- shared utility classes
- domain-specific helpers

Unlike feature modules, helper modules mainly provide **support functionality** for the rest of the system.

---

# Summary

The project structure is designed to balance **clarity, modularity, and scalability**.

Key design principles include:

- separating infrastructure from business features
- grouping reusable code inside the `common` layer
- implementing features as independent modules
- keeping documentation close to the source code

Understanding this structure is essential before contributing to the project.

---

Next, continue with:

**04-development-environment.md**

to learn how to set up the development environment and prepare the system for local development.
