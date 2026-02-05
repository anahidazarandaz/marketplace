# AttributeValue Table Documentation

## Table Summary

**Purpose:**
The `AttributeValue` table stores the actual values for product attributes. It separates the definition of an attribute from its concrete values, allowing flexible assignment to ProductVariants.

**Why it exists:**

* To provide a controlled set of values for each attribute
* To enable dynamic and extensible variant specification
* To allow numeric and textual attribute values for filtering, sorting, and display

**Key relationships:**

* Belongs to an Attribute via `attribute_id`
* Associated with ProductVariants via `ProductVariantAttribute`

---

## Columns Definition Table

| Name          | Type          | Nullable | Description                              | Notes / Business Rule               |
| ------------- | ------------- | -------- | ---------------------------------------- | ----------------------------------- |
| id            | BIGINT        | NO       | Primary key for the attribute value      | Auto-incremented                    |
| attribute_id  | BIGINT        | NO       | References the parent attribute          | FK to Attribute.id; required        |
| value_text    | VARCHAR(255)  | YES      | Textual value for text/select attributes | Nullable for numeric attributes     |
| value_numeric | DECIMAL(20,4) | YES      | Numeric value for number attributes      | Nullable for non-numeric attributes |
| created_at    | DATETIME      | NO       | Record creation timestamp                | Default CURRENT_TIMESTAMP           |
| updated_at    | DATETIME      | NO       | Last update timestamp                    | Auto-updated on modification        |

---

## Keys & Indexes

| Type  | Columns          | Notes / Purpose                          |
| ----- | ---------------- | ---------------------------------------- |
| PK    | id               | Primary key for the attribute value      |
| FK    | attribute_id     | References Attribute.id                  |
| Index | idx_attribute_id | Optimizes queries filtering by attribute |

---

## Constraints & Rules

* **Foreign Key:** `attribute_id` must exist in Attribute table
* **Value enforcement:** Only one of `value_text` or `value_numeric` should be used based on attribute type
* **Logical rules:**

    * For `type='text'` or `select`, `value_text` must be non-null
    * For `type='number'`, `value_numeric` must be non-null

**Notes:**

* This table allows dynamic assignment of attribute values to ProductVariants
* Supports extensible and flexible product specification system
* Application layer should enforce type consistency and validation rules
