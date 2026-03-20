# StockCount Table Documentation

## Table Summary

**Purpose:** The `StockCount` table represents a physical inventory audit session (stocktake).

**Why it exists:**
* To formalize the process of counting inventory.
* To track discrepancies between system records and physical reality.
* To require approval before adjusting stock levels.

**Key relationships:**
* Belongs to a `Warehouse`.
* Has many `StockCountItem`.

---

## Columns Definition Table

| Name        | Type         | Nullable | Description                       | Notes / Business Rule                         |
| ----------- | ------------ | -------- | --------------------------------- | --------------------------------------------- |
| id          | INT       | NO       | Primary key                      | Auto-incremented                              |
| warehouse_id| INT       | NO       | Warehouse being audited          | FK to Warehouse.id                            |
| title       | VARCHAR(255) | NO       | Name/Title of the count session  | e.g., "End of Year Audit 2025"                |
| status      | ENUM         | NO       | Count status                     | `draft`, `ongoing`, `completed`, `approved`, `cancelled` |
| counted_by  | INT       | YES      | User who performed the count     | Optional                                     |
| approved_by  | INT       | YES      | User who approved the variance   | Optional                                     |
| counted_at  | DATETIME     | YES      | Time counting finished           | Nullable                                     |
| approved_at  | DATETIME     | YES      | Time approval was granted        | Nullable                                     |
| created_at  | DATETIME     | NO       | Creation timestamp               | Default CURRENT_TIMESTAMP                     |

---

## Keys & Indexes

| Type | Columns                    | Notes / Purpose                           |
| ---- | -------------------------- | ----------------------------------------- |
| PK   | id                         | Primary key                               |
| FK   | warehouse_id               | References Warehouse.id                   |

---

## Constraints & Rules

* **Approval:** Stock adjustments should only be posted if `status` is `approved`.
* **Finality:** Once `approved`, the count should not be modified (enforced at app level).
