# InventorySerial Table Documentation

## Table Summary

**Purpose:** The `InventorySerial` table tracks individual units of products that require unique identification (e.g., via IMEI, Serial Number).

**Why it exists:**
* To manage warranty information.
* To prevent fraud and theft.
* To track the specific location of high-value items.

**Key relationships:**
* Belongs to a `Warehouse`.
* References a `ProductVariant`.
* Located in a `WarehouseLocation`.

---

## Columns Definition Table

| Name             | Type          | Nullable | Description                       | Notes / Business Rule                         |
| ---------------- | ------------- | -------- | --------------------------------- | --------------------------------------------- |
| id               | INT        | NO       | Primary key                      | Auto-incremented                              |
| warehouse_id     | INT        | NO       | Current warehouse                | FK to Warehouse.id                            |
| variant_id       | INT        | NO       | Product variant                  | FK to ProductVariant.id                       |
| serial_number    | VARCHAR(100)  | NO       | Unique Serial ID                 | Globally unique                               |
| purchase_cost    | DECIMAL(20,4) | YES      | Cost of this specific unit        | Optional                                     |
| purchase_date    | DATE          | YES      | Date of acquisition              | Optional                                     |
| warranty_expiry  | DATE          | YES      | Warranty end date                | Optional                                     |
| status           | ENUM          | NO       | Current status                   | `in_stock`, `sold`, `reserved`, `damaged`      |
| sale_reference_id| INT        | YES      | Reference to sale transaction    | Optional                                     |
| location_id      | INT        | YES      | Specific bin location            | FK to WarehouseLocation.id                    |
| created_at       | DATETIME      | NO       | Timestamp                        | Default CURRENT_TIMESTAMP                     |
| updated_at       | DATETIME      | NO       | Last update                      | Auto-updated                                  |
| is_deleted       | BOOLEAN       | NO       | Soft delete flag                 | Default FALSE                                 |

---

## Keys & Indexes

| Type   | Columns                    | Notes / Purpose                           |
| ------ | -------------------------- | ----------------------------------------- |
| PK     | id                         | Primary key                               |
| Unique | serial_number              | Ensures global uniqueness                 |
| FK     | warehouse_id               | References Warehouse.id                   |
| FK     | variant_id                 | References ProductVariant.id              |
| FK     | location_id                | References WarehouseLocation.id           |

---

## Constraints & Rules

* **Uniqueness:** `serial_number` must be unique across the entire system (even across warehouses).
* **Status Flow:** Status should transition logically (e.g., `in_stock` -> `reserved` -> `sold`).
