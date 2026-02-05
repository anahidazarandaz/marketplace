# RAM Table Documentation

## Table Summary

**Purpose:**
The `Ram` table defines standardized RAM options for product variants (e.g., 4GB, 8GB, 16GB). It ensures consistency and allows filtering, sorting, and validation of variants.

**Why it exists:**

* To maintain a controlled list of RAM capacities
* To enable filtering and comparison across variants
* To allow optional deactivation of obsolete RAM options

**Key relationships:**

* ProductVariants may reference a RAM option via `ram_id`

---

## Columns Definition Table

| Name       | Type        | Nullable | Description                       | Notes / Business Rule        |
| ---------- | ----------- | -------- | --------------------------------- | ---------------------------- |
| id         | BIGINT      | NO       | Primary key for the RAM option    | Auto-incremented             |
| value      | VARCHAR(50) | NO       | RAM size/value (e.g., 8GB)        | Required                     |
| is_active  | BOOLEAN     | NO       | Indicates if RAM option is active | Default TRUE                 |
| created_at | DATETIME    | NO       | Record creation timestamp         | Default CURRENT_TIMESTAMP    |
| updated_at | DATETIME    | NO       | Last update timestamp             | Auto-updated on modification |

---

## Keys & Indexes

| Type | Columns | Notes / Purpose                |
| ---- | ------- | ------------------------------ |
| PK   | id      | Primary key for the RAM option |

---

## Constraints & Rules

* **Soft delete:** Not implemented; deactivation is handled via `is_active`
* **Status/active flag:** `is_active` controls availability
* **Uniqueness:** `value` is expected to be unique (enforced at application level if needed)

**Notes:**

* Referenced by ProductVariant for consistent variant specification
* RAM entries are relatively static and change infrequently
