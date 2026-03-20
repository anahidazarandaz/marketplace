# StockMovement Table Documentation

## Table Summary

**Purpose:** The `StockMovement` table manages the transfer of inventory between two warehouses.

**Why it exists:**
* To coordinate the complex process of moving stock (Request -> Ship -> Receive).
* To track the status of in-transit inventory.
* To provide a document trail for inter-warehouse logistics.

**Key relationships:**
* References `from_warehouse_id` (Source).
* References `to_warehouse_id` (Destination).
* References a `ProductVariant`.

---

## Columns Definition Table

| Name              | Type         | Nullable | Description                       | Notes / Business Rule                         |
| ----------------- | ------------ | -------- | --------------------------------- | --------------------------------------------- |
| id                | INT       | NO       | Primary key                      | Auto-incremented                              |
| from_warehouse_id | INT       | NO       | Source warehouse                 | FK to Warehouse.id                            |
| to_warehouse_id   | INT       | NO       | Destination warehouse            | FK to Warehouse.id                            |
| variant_id        | INT       | NO       | Product variant                  | FK to ProductVariant.id                       |
| quantity          | INT          | NO       | Quantity to transfer             | Must be positive                              |
| status            | ENUM         | NO       | Transfer status                  | `pending`, `in_transit`, `completed`, `cancelled` |
| requested_by      | INT       | YES      | User who requested transfer      | Optional                                     |
| completed_by      | INT       | YES      | User who confirmed receipt       | Optional                                     |
| notes             | TEXT         | YES      | Additional notes                 | Optional                                     |
| created_at        | DATETIME     | NO       | Request timestamp                | Default CURRENT_TIMESTAMP                     |
| updated_at        | DATETIME     | NO       | Last update timestamp            | Auto-updated                                  |
| created_by        | INT       | YES      | Creator ID                       | Optional                                     |

---

## Keys & Indexes

| Type | Columns                        | Notes / Purpose                           |
| ---- | ------------------------------ | ----------------------------------------- |
| PK   | id                             | Primary key                               |
| FK   | from_warehouse_id              | References Warehouse.id                   |
| FK   | to_warehouse_id                | References Warehouse.id                   |
| FK   | variant_id                     | References ProductVariant.id              |
| Index| idx-stock_movement-from_warehouse_id | Filter by source warehouse          |
| Index| idx-stock_movement-to_warehouse_id   | Filter by destination warehouse       |

---

## Constraints & Rules

* **Distinct Warehouses:** `from_warehouse_id` and `to_warehouse_id` cannot be the same.
* **Status Workflow:** Status must progress from `pending` to `in_transit` to `completed`.
