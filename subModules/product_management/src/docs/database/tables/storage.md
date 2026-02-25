# Storage Table Documentation

## Table Summary

**Purpose:**
The `Storage` table defines standardized storage capacities for product variants (e.g., 64GB, 128GB). It ensures consistency across variants and simplifies filtering and comparison.

**Why it exists:**

* To maintain a controlled list of storage options
* To enable filtering, sorting, and validation of variants
* To allow optional deactivation of obsolete storage sizes

**Key relationships:**

* ProductVariants may reference a Storage via `storage_id`

---

## Columns Definition Table

| Name       | Type        | Nullable | Description                           | Notes / Business Rule        |
| ---------- | ----------- | -------- | ------------------------------------- | ---------------------------- |
| id         | BIGINT      | NO       | Primary key for the storage option    | Auto-incremented             |
| value      | VARCHAR(50) | NO       | Storage size/value (e.g., 128GB)      | Required                     |
| is_active  | BOOLEAN     | NO       | Indicates if storage option is active | Default TRUE                 |
| created_at | DATETIME    | NO       | Record creation timestamp             | Default CURRENT_TIMESTAMP    |
| updated_at | DATETIME    | NO       | Last update timestamp                 | Auto-updated on modification |

---

## Keys & Indexes

| Type | Columns | Notes / Purpose                    |
| ---- | ------- | ---------------------------------- |
| PK   | id      | Primary key for the storage option |

---

## Constraints & Rules

* **Soft delete:** Not implemented; deactivation is handled via `is_active`
* **Status/active flag:** `is_active` controls availability
* **Uniqueness:** `value` is expected to be unique (enforced at application level if needed)

**Notes:**

* Referenced by ProductVariant for consistent variant specification
* Storage entries are relatively static and change infrequently
