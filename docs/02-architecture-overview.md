# Architecture Overview

## System Architecture

The Avapardaz Software Lab backend is designed using a **Modular Monolith architecture**.

In this architecture, the entire application runs as a **single deployable system**, but the internal structure is divided into **independent modules**. Each module encapsulates its own functionality, logic, and database migrations while still operating within the same application runtime.

This design provides a balance between simplicity and scalability:

- The system remains easy to deploy and manage because it is a single application.
- Features are organized into modules, preventing the codebase from becoming disorganized as the project grows.

Within the project, most business features are implemented as **submodules** located in the `subModules` directory.

Each module may contain its own:

- controllers
- models
- services
- repositories
- migrations
- views
- API endpoints

This modular design helps developers work on different parts of the system independently without creating unnecessary coupling between components.

---

## MVC Structure in Yii2

The project is built using the **Yii2 Framework**, which follows the **Model–View–Controller (MVC)** architectural pattern.

This pattern separates application responsibilities into three main layers:

### Model

Models represent the **data layer** and business entities of the system.

Responsibilities of models include:

- representing database tables
- defining validation rules
- handling data relationships
- interacting with the database through ActiveRecord

Example responsibilities:

- Product data
- Inventory records
- User information

---

### View

Views are responsible for **presenting data to the user**.

They contain the user interface logic and display the data provided by controllers.  
Views usually include:

- HTML templates
- UI components
- rendering of model data

Views are typically stored inside the module or application view directories.

---

### Controller

Controllers act as the **entry point for user requests**.

Their responsibilities include:

- receiving HTTP requests
- processing input
- calling services or models
- returning responses or rendering views

Controllers coordinate between the application logic and the user interface.

---

## Module Communication

Modules in the system are designed to be **logically separated**, but they may still interact with each other when necessary.

Typical interactions include:

- using shared models from the `common` layer
- calling services from another module
- sharing helper libraries

However, modules should avoid unnecessary dependencies to maintain **loose coupling**.

Good practices include:

- keeping business logic inside services
- avoiding direct access to another module's internal implementation
- using well-defined interfaces when interaction is necessary

---

## API Structure and Versioning

Some modules expose **API endpoints** for programmatic access.  
To maintain long-term compatibility, the system uses **API versioning**.

API endpoints are typically organized by version directories.

Example structure:

```
Inventory
 └── api
      └── v1
          └── controllers
```

This approach allows the system to:

- introduce new API versions without breaking existing clients
- maintain backward compatibility
- gradually evolve the API design

Future versions can be introduced alongside existing ones:

```
api
 ├── v1
 └── v2
```

---

## Application Bootstrapping

The system uses several **bootstrap components** to initialize critical functionality during application startup.

Bootstrap classes are executed early in the application lifecycle and are responsible for preparing core infrastructure.

One important example is:

```
TenantDatabaseBootstrap
```

This component is responsible for handling **tenant-aware database configuration**, allowing the system to dynamically determine which database or schema should be used for a given tenant.

Bootstrapping ensures that required services and configurations are ready before the application starts handling requests.

---

## Path Aliases

Yii2 provides a mechanism called **path aliases**, which allows the application to reference important directories using logical names instead of hard-coded paths.

Aliases make the system easier to maintain and refactor.

For example, instead of referencing long file paths directly, the application can use predefined aliases such as:

- `@backend`
- `@common`
- `@subModules`

Aliases are defined during application configuration and can be used throughout the codebase for:

- loading classes
- referencing files
- configuring components
- resolving module paths

Using aliases improves readability and prevents path-related issues when the project structure changes.

---

## Summary

The architecture of Avapardaz Software Lab is built around a **modular monolith design combined with the MVC pattern of Yii2**.

Key characteristics of the architecture include:

- modular feature development
- clear separation of responsibilities through MVC
- versioned APIs
- bootstrapped infrastructure components
- flexible path management using aliases

This structure allows the system to remain organized, scalable, and maintainable while still being simple enough for new contributors to understand and extend.

---

To continue exploring how the repository is organized, proceed to:

**03-project-structure.md**
