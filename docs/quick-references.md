
# Quick References

This discussion focused on **redesigning and expanding the `quick_references.md` documentation** with a strong emphasis on the **Yii2 Framework**, tailored specifically for the Avapardaz project.

The goal was to transform the file from a generic syntax reference into a **practical, developer‑oriented guide** that reflects the real architecture and coding patterns used in the project.

---

# 1. Strategic Shift: Dedicated Yii2 Reference

A key architectural decision was made:

- `quick_references.md` will focus **exclusively on Yii2**
- **PHP and SQL references will be provided as separate documents**
- The Yii2 reference should be **practical, structured, and aligned with the Avapardaz codebase**

This ensures the document acts as a **fast operational guide** rather than a generic framework cheat sheet.

---

# 2. Professional Yii2 Content Requirements

The user provided a highly structured example covering **model architecture in Yii2**, which served as the foundation for the document.

The reference includes the following major areas:

## ActiveRecord Model Structure

### Core Static Methods
- `tableName()`
- `find()`
- `primaryKey()`

### Validation & Attributes
- `rules()`
- `attributeLabels()`
- `scenarios()`

### Behaviors
Common behaviors used in the project:

- `TimestampBehavior`
- `BlameableBehavior`
- Project-specific behaviors such as `SoftDeleteBehavior`

### Events
Lifecycle hooks including:

- `beforeValidate`
- `beforeSave`
- `afterSave`
- `afterFind`
- `beforeDelete`

### Relations
Standard relational patterns:

- `hasOne`
- `hasMany`
- junction tables
- lazy vs eager loading

### Custom Getters
Derived attributes such as:

- computed fields
- formatted values
- helper accessors

### Domain Operations
Business logic methods implemented directly in the model.

### Notification Methods
Utility methods responsible for triggering internal notifications.

### Constants
Domain constants representing statuses, types, and flags.

---

# 3. Query Layer

Custom query classes allow reusable filtering logic.

Typical patterns include:

- `notDeleted()`
- `byUser($userId)`
- `active()`
- `recent()`

These scopes help standardize filtering across the application.

---

# 4. Search Models

Search models encapsulate filtering logic used by grids and listings.

Typical structure:

- validation rules
- `search($params)`
- `ActiveDataProvider`
- dynamic filtering conditions

These models are primarily used in **index views and admin panels**.

---

# 5. Form Models

Form models are used when data handling is **separate from database entities**.

Typical use cases:

- authentication
- complex multi-step forms
- external API inputs
- composite form logic

They provide:

- attributes
- validation rules
- processing methods

---

# 6. Generic Models (Multi‑Tenant Access)

The project includes **generic database models** designed to interact with multiple tenant databases.

These models abstract:

- dynamic database connections
- tenant-aware queries
- shared schema logic

---

# 7. Controller Action Patterns

Common controller actions used throughout the system include:

### Standard CRUD

- `actionIndex`
- `actionView`
- `actionCreate`
- `actionUpdate`
- `actionDelete`

### Project-Specific Actions

- `actionUpdateStatus`
- `actionBulkAction`
- `actionToggle`
- custom API endpoints

Each action follows a consistent pattern:

1. Retrieve or initialize model
2. Load request data
3. Validate and save
4. Return response or redirect

---

# 8. Views and Layout Structure

Views follow Yii's MVC separation:

- controller prepares data
- view renders presentation
- layout wraps the final output

The project includes:

- main layout
- sidebar navigation
- modular view directories

---

# 9. Database Migrations

Schema changes are managed through Yii migrations.

Common commands:

```
yii migrate/create create_table_example
yii migrate
yii migrate/down
```

This ensures **version-controlled database evolution**.

---

# 10. Gii Code Generator

Yii's Gii tool is used to accelerate development:

- model generation
- CRUD scaffolding
- form generation

Generated code should always be **reviewed and adjusted to match project conventions**.

---

# 11. Console Commands

Useful Yii CLI commands include:

```
yii migrate
yii migrate/create
yii cache/flush-all
yii help
```

Console controllers may also implement **custom automation tasks**.

---

# 12. Debugging and Logging

Yii provides several debugging tools:

- Yii Debug Toolbar
- log targets
- error handler
- profiling tools

Logs are typically written to:

```
runtime/logs/app.log
```

---

# 13. Project‑Specific Development Patterns

The Avapardaz project follows several architectural patterns:

- modular backend structure
- tenant-aware data models
- versioned API modules
- standardized controller actions
- reusable query scopes

These conventions ensure consistency across the codebase.

---

# 14. Developer Goal

The final objective of this documentation is to provide:

- a **fast reference for Yii2 development**
- guidance aligned with **Avapardaz architecture**
- onboarding support for **junior developers and interns**

By centralizing common patterns, this document reduces the need to repeatedly search the official Yii documentation while maintaining project consistency. 
