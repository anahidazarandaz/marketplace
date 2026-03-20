# StockCountItem Table Documentation

## Table Summary

**Purpose:** The `StockCountItem` table records the specific counts for each product variant within a stock count session.

**Why it exists:**
* To record the expected (system) vs. counted (physical) quantities.
* To calculate variance and reasons for discrepancies.
* To trigger adjustments for specific items.

**Key relationships:**
* Belongs to a `StockCount`.
* References a `ProductVariant`.
* References a `WarehouseLocation`.

---

## Columns Definition Table

| Name          | Type          | Nullable | Description                       | Notes / Business Rule                         |
| ------------- | ------------- | -------- | --------------------------------- | --------------------------------------------- |
| id            | INT        | NO       | Primary key                      | Auto-incremented                              |
| stock_count_id| INT       | NO       | Parent stock count session       | FK to StockCount.id                           |
| variant_id    | INT        | NO       | Product variant being counted    | FK to ProductVariant.id                       |
| location_id   | INT        | YES      | Specific location of count       | FK to WarehouseLocation.id                    |
| expected_qty  | INT           | NO       | System quantity before count     | Default ۰                                     |
| counted_qty   | INT           | NO       | Physical quantity found          | Default ۰                                     |
| variance_qty  | INT           | NO       | Difference (counted - expected)  | Calculated field                              |
| cost_price    | DECIMAL(20,4) | YES      | Unit cost for valuation          | Optional                                     |
| reason        | VARCHAR(255)  | YES      | Explanation for variance         | Optional                                     |
| created_at    | DATETIME      | NO       | Creation timestamp               | Default CURRENT_TIMESTAMP                     |

---

## Keys & Indexes

| Type | Columns                        | Notes / Purpose                           |
| ---- | ------------------------------ | ----------------------------------------- |
| PK   | id                             | Primary key                               |
| FK   | stock_count_id                 | References StockCount.id                  |
| FK   | variant_id                     | References ProductVariant.id               |
| FK   | location_id                    | References WarehouseLocation.id            |
| Index| idx-stock_count_item-stock_count_id | Fast retrieval of items for a count |
| Index| idx-stock_count_item-variant_id   | Filtering by variant                  |

---

## Constraints & Rules

* **Variance Calculation:** `variance_qty` should ideally be calculated as `counted_qty - expected_qty`.
* **Adjustment Logic:** Application logic should use this record to generate an `adjustment` transaction in `StockTransaction` if the count is approved.
