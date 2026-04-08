# Views and Sidebar

## Overview

The **Avapardaz Software Lab** backend uses Yii2’s **layout and view system** to render user interfaces in a structured and consistent way.

All backend pages share a **common layout**, which includes:

- a header
- a sidebar navigation menu
- the main content area
- footer elements

Each module is responsible only for **rendering its own views**, while the layout handles the overall page structure.

This approach ensures that all modules follow a **consistent UI structure** without duplicating layout code.

---

# Backend Layout Structure

In Yii2, a **layout** defines the outer structure of a page.

The main backend layout is located at:

```
backend/views/layouts/main.php
```

This file is responsible for rendering:

- the sidebar navigation
- the main content container
- global CSS and JS assets

Inside this layout, the actual page content is injected using:

```php
<?= $content ?>
```

Whenever a controller renders a view, Yii automatically places that view inside the layout.

Example layout structure (simplified):

```php
<body>

<div class="wrapper">

    <?= $this->render('sidebar') ?>

    <div class="content-wrapper">
        <?= $content ?>
    </div>

</div>

</body>
```

This means that **modules do not need to implement their own layout**.

---

# Sidebar Navigation

The **sidebar** provides navigation between different parts of the backend system.

It is shared across all modules and typically includes links such as:

- Dashboard
- Product Management
- Inventory
- User Management

Example modules used in the project:

```
product_management
inventory
```

The sidebar is rendered from the main layout and displays links to module routes.

Example sidebar link:

```
/product-management/product/index
```

or

```
/inventory/warehouse/index
```

Developers usually do **not modify the sidebar directly inside their views**.

Instead, modules should ensure their routes are accessible so they can be linked from the sidebar.

---

# View File Structure

Views are responsible for displaying data and UI elements.

In this project, each module stores its views inside:

```
subModules/module_name/src/views
```

Example structure:

```
subModules/product_management/src/views/product
subModules/inventory/src/views/warehouse
```

Inside these directories, each controller action corresponds to a view file.

Example:

```
ProductController → index.php
InventoryController → index.php
```

Example full path:

```
subModules/product_management/src/views/product/index.php
```

---

# Rendering Views from Controllers

Controllers render views using the `render()` method.

Example controller:

```php
namespace subModules\ProductManagement\controllers;

use yii\web\Controller;

class ProductController extends Controller
{
    public function actionIndex()
    {
        $products = [
            ['id' => 1, 'name' => 'Keyboard'],
            ['id' => 2, 'name' => 'Mouse'],
        ];

        return $this->render('index', [
            'products' => $products,
        ]);
    }
}
```

In this example:

- the controller prepares the data
- the view displays the data

The rendered view will automatically be inserted into the main layout.

---

# Displaying Data in Views

Views receive data passed from the controller.

Example view:

```
subModules/product_management/src/views/product/index.php
```

Example code:

```php
<?php
use yii\helpers\Html;
?>

<h1>Product List</h1>

<?php if (!empty($products)): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= Html::encode($product['id']) ?></td>
            <td><?= Html::encode($product['name']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>
<?php else: ?>
<p>No products available.</p>
<?php endif; ?>
```

This example demonstrates:

- receiving data from the controller
- looping through records
- displaying data in a table
- using `Html::encode()` to prevent XSS attacks

---

# Using Pjax for Dynamic Updates

In some views, **Pjax** can be used to update parts of the page without a full reload.

Example:

```php
use yii\widgets\Pjax;

Pjax::begin();
```

and

```php
Pjax::end();
```

This allows sections of the page to refresh asynchronously when interacting with filters or pagination.

---

# Styling and Layout Adjustments

The backend layout styling is handled using the project's CSS files.

Important file:

```
backend/web/css/style.min.css
```

This file ensures:

- proper alignment between the sidebar and content
- responsive layout behavior
- consistent styling across modules

Module views should **not override global layout styles unnecessarily**.

---

# Best Practices for Views

When creating views in this project, developers should follow these practices:

• keep views focused on presentation only  
• avoid placing business logic inside views  
• retrieve data in controllers or services  
• use Yii helpers such as `Html` for safe rendering  
• maintain a consistent UI structure

This helps keep the code clean and easier to maintain.

---

# Summary

The backend UI uses Yii2’s **layout and view system** to create a consistent interface.

Key points:

• the main layout is located in `backend/views/layouts/main.php`  
• the layout renders the sidebar and content area  
• modules only implement their own views  
• views are stored inside `subModules/module_name/src/views`  
• controllers pass data to views using `render()`  
• the sidebar provides navigation across modules

By following this structure, developers can build backend interfaces that integrate smoothly with the overall system.

---

Next, continue with:

**10-git-workflow.md**

This document explains the Git branching strategy, commit conventions, and the process for submitting code changes in the project.
