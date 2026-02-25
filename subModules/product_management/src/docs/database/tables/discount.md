
# Discount Table Documentation

## Table Summary

**Purpose:**
The `Discount` table defines promotional discounts that can be applied to products, categories, brands, or variants. It stores type, value, active period, and priority.

**Why it exists:**

* To centralize management of promotions.
* To allow multiple discount types (percentage or fixed).
* To enable time-based activation and priority ordering.

**Key relationships:**

* Can be linked to variants, products, categories, or brands via `DiscountItem`.

---

## Columns Definition Table

| Name       | Type          | Nullable | Description                                 | Notes / Business Rule         |
| ---------- | ------------- | -------- | ------------------------------------------- | ----------------------------- |
| id         | BIGINT        | NO       | Primary key                                 | Auto-incremented              |
| title      | VARCHAR(255)  | NO       | Name of the discount                        | Required                      |
| type       | ENUM          | NO       | Discount type                               | Values: `percentage`, `fixed` |
| value      | DECIMAL(20,4) | NO       | Discount value                              | Required                      |
| starts_at  | DATETIME      | NO       | Discount start timestamp                    | Required                      |
| ends_at    | DATETIME      | NO       | Discount end timestamp                      | Required                      |
| is_active  | BOOLEAN       | NO       | Active status of discount                   | Default TRUE                  |
| priority   | INT           | NO       | Priority of discount (higher applies first) | Default 0                     |
| created_at | DATETIME      | NO       | Timestamp when discount was created         | Default CURRENT_TIMESTAMP     |
| created_by | BIGINT        | YES      | User ID who created the discount            | Optional                      |
| updated_at | DATETIME      | YES      | Last update timestamp                       | Auto-updated on modification  |
| updated_by | BIGINT        | YES      | User ID who last updated the discount       | Optional                      |

---

## Keys & Indexes

| Type  | Columns       | Notes / Purpose                        |
| ----- | ------------- | -------------------------------------- |
| PK    | id            | Primary key                            |
| Index | idx_is_active | Optimizes queries for active discounts |
| Index | idx_starts_at | Optimizes filtering by start date      |
| Index | idx_ends_at   | Optimizes filtering by end date        |

---

## Constraints & Rules

* **Value:** Must be >= 0
* **Time range:** `starts_at` <= `ends_at`
* **Type:** Must be one of `percentage` or `fixed`
* **Priority:** Determines order if multiple discounts apply
