# ProductVariantAttribute Table Documentation

## Table Summary

**Purpose:**
The `ProductVariantAttribute` table links ProductVariants with specific AttributeValues. It allows each variant to have multiple attributes dynamically without altering the schema.

**Why it exists:**

* To implement the flexible attribute system for product variants
* To enable filtering, sorting, and display of variant-specific attributes
* To decouple variant data from the attribute definition for extensibility

**Key relationships:**

* Belongs to a ProductVariant via `variant_id`
* References an AttributeValue via `attribute_value_id`

---

## Columns Definition Table

| Name               | Type   | Nullable | Description                               | Notes / Business Rule             |
| ------------------ | ------ | -------- | ----------------------------------------- | --------------------------------- |
| id                 | BIGINT | NO       | Primary key                               | Auto-incremented                  |
| variant_id         | BIGINT | NO       | References the associated product variant | FK to ProductVariant.id; required |
| attribute_value_id | BIGINT | NO       | References the associated attribute value | FK to AttributeValue.id; required |

---

## Keys & Indexes

| Type  | Columns                | Notes / Purpose                                |
| ----- | ---------------------- | ---------------------------------------------- |
| PK    | id                     | Primary key for the pivot record               |
| FK    | variant_id             | References ProductVariant.id                   |
| FK    | attribute_value_id     | References AttributeValue.id                   |
| Index | idx_variant_id         | Optimizes queries filtering by variant         |
| Index | idx_attribute_value_id | Optimizes queries filtering by attribute value |

---

## Constraints & Rules

* **Foreign Keys:** `variant_id` must exist in ProductVariant; `attribute_value_id` must exist in AttributeValue
* **Logical rules:**

    * Each combination of variant_id + attribute_value_id should be unique (enforced at application layer)
    * Allows many-to-many relationships between variants and attributes

**Notes:**

* Core pivot table for the dynamic attribute system
* Supports extensible, filterable, and displayable attributes per variant
* Application layer should enforce uniqueness and type consistency
