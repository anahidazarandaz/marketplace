# InventoryStock Table Documentation

## Table Summary

**Purpose:** The `InventoryStock` table stores the current aggregate quantities of product variants within each warehouse.

**Why it exists:**
* To provide fast access to available stock without summing transaction history.
* To manage reservation logic (`quantity_reserved`).
* To track reorder points for procurement alerts.

**Key relationships:**
* Belongs to a `Warehouse`.
* References a `ProductVariant`.

---

## Columns Definition Table

| Name             | Type          | Nullable | Description                       | Notes / Business Rule                         |
| ---------------- | ------------- | -------- | --------------------------------- | --------------------------------------------- |
| id               | INT        | NO       | Primary key                      | Auto-incremented                              |
| warehouse_id     | INT        | NO       | Warehouse location               | FK to Warehouse.id                            |
| variant_id       | INT        | NO       | Product variant                  | FK to ProductVariant.id                       |
| quantity_on_hand | INT           | NO       | Physical stock count             | Default ۰                                     |
| quantity_reserved| INT           | NO       | Allocated but not shipped stock  | Default ۰                                     |
| reorder_level    | INT           | NO       | Threshold for low stock alert    | Default ۰                                     |
| max_stock        | INT           | YES      | Maximum capacity limit           | Optional                                     |
| last_cost_price  | DECIMAL(20,4) | YES      | Most recent purchase cost        | Used for valuation                            |
| updated_at       | DATETIME      | NO       | Last update timestamp            | Auto-updated                                  |

---

## Keys & Indexes

| Type   | Columns                        | Notes / Purpose                                      |
| ------ | ------------------------------ | ---------------------------------------------------- |
| PK     | id                             | Primary key                                          |
| Unique | warehouse_id, variant_id       | Ensures one stock record per variant per warehouse   |
| FK     | warehouse_id                   | References Warehouse.id                              |
| FK     | variant_id                     | References ProductVariant.id                         |
| Index  | idx-inventory_stock-variant_id | Fast lookup of warehouses stocking a variant        |

---

## Constraints & Rules

* **Uniqueness:** A combination of `warehouse_id` and `variant_id` must be unique.
* **Non-Negative:** Quantities should not be negative (enforced at application level).
