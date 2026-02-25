# ProductVariantPriceHistory Table Documentation

## Table Summary

**Purpose:**
The `ProductVariantPriceHistory` table tracks all historical price changes for product variants. It allows auditing price modifications, recording the reason for the change, and tracking who made the change.

**Why it exists:**

* To maintain an audit trail of price changes for each variant.
* To support reporting, rollback, or analytics on pricing.

**Key relationships:**

* Belongs to one ProductVariant (`variant_id`).

---

## Columns Definition Table

| Name          | Type          | Nullable | Description                                | Notes / Business Rule             |
| ------------- | ------------- | -------- | ------------------------------------------ | --------------------------------- |
| id            | BIGINT        | NO       | Primary key                                | Auto-incremented                  |
| variant_id    | BIGINT        | NO       | References the variant whose price changed | FK to ProductVariant.id; required |
| old_price     | DECIMAL(20,4) | NO       | Price before the change                    | Required                          |
| new_price     | DECIMAL(20,4) | NO       | Price after the change                     | Required                          |
| change_reason | TEXT          | YES      | Reason for the price change                | Optional; e.g., promotion, update |
| changed_by    | BIGINT        | YES      | User ID who performed the change           | Optional                          |
| created_at    | DATETIME      | NO       | Timestamp of the change                    | Default CURRENT_TIMESTAMP         |

---

## Keys & Indexes

| Type  | Columns        | Notes / Purpose                        |
| ----- | -------------- | -------------------------------------- |
| PK    | id             | Primary key for the table              |
| FK    | variant_id     | References ProductVariant.id           |
| Index | idx_variant_id | Optimizes queries filtering by variant |

---

## Constraints & Rules

* **Foreign key:** `variant_id` must reference a valid ProductVariant.
* **Price consistency:** `new_price` may differ from `old_price`; both must be >= 0.
* **Audit:** `change_reason` and `changed_by` are optional but recommended.