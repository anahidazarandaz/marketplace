# InventoryLocationMapping Table Documentation

## Table Summary

**Purpose:** The `InventoryLocationMapping` table tracks the exact quantity of a product variant stored in specific bin locations within a warehouse.

**Why it exists:**
* To provide granular visibility of stock distribution (e.g., ۵ units in Bin A and ۵ units in Bin B).
* To support efficient picking operations by identifying precise locations.
* To complement the aggregate `InventoryStock` table with location-specific details.

**Key relationships:**
* Belongs to a `Warehouse`.
* References a `ProductVariant`.
* References a `WarehouseLocation`.

---

## Columns Definition Table

| Name        | Type   | Nullable | Description                       | Notes / Business Rule                         |
| ----------- | ------ | -------- | --------------------------------- | --------------------------------------------- |
| id          | INT | NO       | Primary key                      | Auto-incremented                              |
| warehouse_id| INT | NO       | Warehouse context                | FK to Warehouse.id                            |
| variant_id  | INT | NO       | Product variant                  | FK to ProductVariant.id                       |
| location_id | INT | NO       | Specific bin/shelf               | FK to WarehouseLocation.id                    |
| quantity    | INT    | NO       | Quantity in this specific location| Default ۰                                     |

---

## Keys & Indexes

| Type   | Columns                        | Notes / Purpose                                      |
| ------ | ------------------------------ | ---------------------------------------------------- |
| PK     | id                             | Primary key                                          |
| Unique | warehouse_id, variant_id, location_id | Ensures one record per variant per location    |
| FK     | warehouse_id                   | References Warehouse.id                              |
| FK     | variant_id                     | References ProductVariant.id                         |
| FK     | location_id                    | References WarehouseLocation.id                      |

---

## Constraints & Rules

* **Uniqueness:** The combination of `warehouse_id`, `variant_id`, and `location_id` must be unique. You cannot have two different quantity records for the same item in the same bin.
* **Consistency:** The sum of `quantity` in this table for a given `warehouse_id` and `variant_id` should ideally match the `quantity_on_hand` in the `InventoryStock` table.