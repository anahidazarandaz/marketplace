# Creating a New Submodule

## Overview

One of the main goals of the **Avapardaz Software Lab** project is to help backend interns learn how to design and implement features using a **modular architecture**.

Each new feature is usually implemented as a **separate submodule** inside the `subModules` directory.

This document explains the **standard process for creating a new submodule**, from creating a development branch to implementing and testing the module.

Following these steps ensures that all developers follow the same conventions and maintain consistency across the project.

---

# Step 1 — Create a Development Branch

Before starting any development work, you must create a **separate Git branch**.

Branches allow developers to work independently without affecting the main codebase.

Typical branch naming conventions are:

```
feature/module-name
```

Example:

```
feature/inventory-management
```

For training exercises, interns may also create branches using their own names:

```
your-name
```

Example:

```
zahra
```

To create a branch:

```
git checkout -b feature/your-module-name
```

After pushing your branch to GitLab, it will be available at:

```
https://git.abrsa.ir/AHSH/avapardaz-lab/-/tree/branch-name
```

Example:

```
https://git.abrsa.ir/AHSH/avapardaz-lab/-/tree/feature/inventory-management
```

All development should happen inside your own branch.

---

# Step 2 — Create the Submodule Directory

All modules must be placed inside the **subModules** directory.

Example:

```
subModules/your_module_name
```

Example module names:

```
subModules/product_management
subModules/inventory
```

Inside the module directory, create the standard structure used across the project.

Example:

```
subModules/your_module_name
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

Maintaining this structure ensures consistency across all modules.

---

# Step 3 — Create the Module Class

Each submodule must contain a **Module class** that defines how the Yii2 framework loads and initializes the module.

The module class should be created here:

```
subModules/your_module_name/src/Module.php
```

Example structure:

```php
namespace subModules\YourModule;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'subModules\YourModule\controllers';

    public function init()
    {
        parent::init();
    }
}
```

Responsibilities of this class include:

- defining the module namespace
- defining the controller namespace
- configuring module-specific components
- initializing the module

Yii uses this class to register and load the module inside the application.

---

# Step 4 — Register the Module in Application Config

After creating the module, it must be registered in the **backend configuration** so the application can recognize it.

Edit the following file:

```
backend/config/main.php
```

Add the module to the `modules` section.

Example:

```php
'modules' => [
    'inventory' => [
        'class' => 'subModules\Inventory\Module',
    ],
],
```

This tells Yii that a new module named `inventory` exists and where its Module class is located.

Once registered, the module becomes accessible inside the application.

---

# Step 5 — Create a Controller

Controllers handle HTTP requests and connect user actions with business logic.

Controllers should be created inside:

```
src/controllers
```

Example:

```
subModules/inventory/src/controllers/InventoryController.php
```

Example controller:

```php
namespace subModules\Inventory\controllers;

use yii\web\Controller;

class InventoryController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}
```

Controllers should remain simple and delegate complex logic to services.

---

# Step 6 — Create Database Migrations

If the module requires database tables, they must be created using **Yii2 migrations**.

Migration files should be placed inside:

```
subModules/your_module_name/src/migrations
```

To create a migration:

```
php yii migrate/create create_inventory_table
```

Example migration structure:

```php
public function safeUp()
{
    $this->createTable('inventory', [
        'id' => $this->primaryKey(),
        'product_id' => $this->integer(),
        'quantity' => $this->integer(),
        'created_at' => $this->integer(),
    ]);
}

public function safeDown()
{
    $this->dropTable('inventory');
}
```

Run migrations using:

```
php yii migrate
```

Migrations ensure that database changes are version controlled and reproducible.

---

# Step 7 — Test the Module

After implementing the module, it must be tested to ensure it works correctly.

Verification checklist:

• the module loads without errors  
• the controller routes are accessible  
• views render correctly  
• migrations execute successfully  
• database tables are created  
• no errors appear in application logs

Example module route:

```
/inventory/warehouse/index
```

Open the route in your browser and confirm that the page loads correctly.

---

# Commit and Push Your Changes

After completing development:

1. Commit your changes using the project's commit conventions.

Example:

```
git add .
git commit -m "feat(inventory): add inventory module structure"
```

2. Push your branch to GitLab:

```
git push origin feature/your-module-name
```

Your changes will then be available for **code review**.

---

# Important Notes

• Follow the project's **commit conventions** when committing code.  
• Document your database structure inside the module's `docs/database.md`.  
• Keep controllers lightweight and place business logic inside services.  
• Maintain the standard directory structure for all modules.

---

# Summary

Creating a new submodule involves the following steps:

1. Create a development branch
2. Create the module directory in `subModules`
3. Implement the `Module.php` class
4. Register the module in `backend/config/main.php`
5. Create controllers and views
6. Add database migrations if needed
7. Test the module locally

Following this process ensures that all modules in the system remain **consistent, maintainable, and easy to understand**.

---

Next, continue with:

**08-database-documentation.md**

This document explains how database schemas should be documented for each module.
