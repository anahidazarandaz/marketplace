# StockTransaction Table Documentation

## Table Summary

**Purpose:** The `StockTransaction` table is the immutable log of all inventory movements. It records every increase or decrease in stock.

**Why it exists:**
* To provide a complete audit trail.
* To serve as the source of truth for inventory calculations.
* To enable historical analysis and debugging.

**Key relationships:**
* Belongs to a `Warehouse`.
* References a `ProductVariant`.
* Optionally references `WarehouseLocation` (source/destination).

---

## Columns Definition Table

| Name             | Type          | Nullable | Description                       | Notes / Business Rule                         |
| ---------------- | ------------- | -------- | --------------------------------- | --------------------------------------------- |
| id               | INT        | NO       | Primary key                      | Auto-incremented                              |
| warehouse_id     | INT        | NO       | Warehouse context                | FK to Warehouse.id                            |
| variant_id       | INT        | NO       | Product variant                  | FK to ProductVariant.id                       |
| quantity         | INT           | NO       | Quantity changed                 | Positive or Negative based on logic           |
| type             | ENUM          | NO       | Transaction type                 | `purchase_in`, `sale_out`, `transfer_in`, etc.|
| reference_type   | VARCHAR(50)   | YES      | Source document type             | e.g., "Order", "PurchaseOrder"               |
| reference_id     | INT        | YES      | Source document ID               | Links to external system                      |
| source_location_id| INT       | YES      | Origin location                  | FK to WarehouseLocation.id                    |
| dest_location_id  | INT       | YES      | Destination location             | FK to WarehouseLocation.id                    |
| unit_cost        | DECIMAL(20,4) | YES      | Cost per unit at time of transaction| Used for COGS calculation                  |
| description      | TEXT          | YES      | Notes                            | Optional                                     |
| batch_number     | VARCHAR(50)   | YES      | Batch/Lot identifier             | Optional                                     |
| created_at       | DATETIME      | NO       | Timestamp                        | Default CURRENT_TIMESTAMP                     |
| created_by       | INT        | YES      | User who performed action        | Optional                                     |

---

## Keys & Indexes

| Type | Columns                        | Notes / Purpose                           |
| ---- | ------------------------------ | ----------------------------------------- |
| PK   | id                             | Primary key                               |
| FK   | warehouse_id                   | References Warehouse.id                   |
| FK   | variant_id                     | References ProductVariant.id              |
| FK   | source_location_id             | References WarehouseLocation.id           |
| FK   | dest_location_id               | References WarehouseLocation.id           |
| Index| idx-stock_transaction-warehouse_id | Filter by warehouse                  |
| Index| idx-stock_transaction-variant_id   | Filter by product                     |

---

## Constraints & Rules

* **Immutability:** Records in this table should never be updated or deleted.
* **Type Logic:** `quantity` sign (positive/negative) should align with `type` (e.g., `sale_out` is usually negative).
