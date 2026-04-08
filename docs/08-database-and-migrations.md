# Database and Migrations

## Overview

In the **Avapardaz Software Lab** project, all database changes must be managed using **Yii2 Migrations**.

Migrations provide a structured and version-controlled way to create and modify database schemas. Instead of manually editing the database, developers define changes in migration files that can be executed by the framework.

This approach ensures that:

- database structure is consistent across all environments
- schema changes are version controlled
- new developers can easily set up the database
- database updates are reproducible

Every submodule in the system is responsible for managing **its own database migrations and documentation**.

---

# What is a Migration

A **migration** is a PHP class that describes a change to the database schema.

Typical migration operations include:

- creating tables
- adding or removing columns
- creating indexes
- defining foreign keys
- modifying existing tables

Yii executes these migrations in sequence to build or update the database.

---

# Migration Location in This Project

Each module must store its migrations inside its own directory.

Example:

```
subModules/product_management/src/migrations
```

or

```
subModules/inventory/src/migrations
```

This design ensures that:

- database logic stays close to the module that owns it
- modules remain independent
- database changes are easier to maintain

---

# Creating a Migration

Yii provides a command to generate migration files.

Example:

```
php yii migrate/create create_product_table
```

This command generates a migration file with a timestamp.

Example generated file name:

```
m240101_120000_create_product_table.php
```

The filename structure follows this pattern:

```
mYYYYMMDD_HHMMSS_description
```

Example:

```
m240101_120000_create_product_table
```

Where:

- `YYYYMMDD` → date
- `HHMMSS` → time
- `description` → purpose of the migration

This timestamp ensures migrations run in the correct order.

---

# Migration Structure

Each migration class contains two main methods:

```
safeUp()
safeDown()
```

### safeUp()

Defines the changes to apply to the database.

Example:

```php
public function safeUp()
{
    $this->createTable('product', [
        'id' => $this->primaryKey(),
        'name' => $this->string()->notNull(),
        'price' => $this->decimal(10,2),
        'created_at' => $this->integer(),
    ]);
}
```

---

### safeDown()

Defines how to revert the changes.

Example:

```php
public function safeDown()
{
    $this->dropTable('product');
}
```

This allows developers to **rollback database changes if needed**.

---

# Running Migrations

To apply migrations and update the database schema, run:

```
php yii migrate
```

Yii will automatically:

- detect new migration files
- apply them in order
- update the migration history table

This command should be executed whenever new migrations are added.

---

# Rolling Back Migrations

If a migration needs to be reverted, Yii provides rollback commands.

Rollback the last migration:

```
php yii migrate/down
```

Rollback multiple migrations:

```
php yii migrate/down 3
```

This is useful during development when testing schema changes.

---

# Best Practices for Migrations

When writing migrations, developers should follow these best practices:

• keep migrations small and focused  
• avoid modifying old migrations after they are committed  
• always provide a valid `safeDown()` implementation when possible  
• include indexes and foreign keys where necessary  
• keep migrations inside the module that owns the data

These practices help maintain a reliable and maintainable database history.

---

# Database Documentation (Required)

In addition to migrations, each module must provide **clear database documentation**.

Every module should contain the following file:

```
docs/database.md
```

Example location:

```
subModules/product_management/src/docs/database.md
```

or

```
subModules/inventory/src/docs/database.md
```

---

# What Should Be Documented

The `database.md` file should describe the database structure in a human-readable format.

It should include:

- table descriptions
- column definitions
- relationships between tables
- foreign keys
- indexes
- important constraints

Example documentation sections:

```
Table: product
Purpose: stores product information

Columns:
id
name
price
created_at
```

Documenting the database helps developers understand the system **without reading all migration files**.

---

# Why Documentation is Important

Good database documentation provides several advantages:

- easier onboarding for new developers
- faster debugging
- clearer understanding of data relationships
- improved maintainability

In this project, maintaining `docs/database.md` is considered **a required part of module development**.

---

# Summary

Database changes in this project are managed using **Yii2 migrations**.

Key principles include:

• all schema changes must be written as migrations  
• migrations are stored inside each module  
• migration files follow a timestamp naming convention  
• migrations can be executed or rolled back using Yii CLI  
• each module must include database documentation in `docs/database.md`

Following these practices ensures that the database remains **consistent, traceable, and well-documented** across the entire project.

---

Next, continue with:

**09-views-and-sidebar-usage.md**

This document explains how backend views work and how to use the shared sidebar layout within modules.
