# Attribute Table Documentation

## Table Summary

**Purpose:**
The `Attribute` table defines product attributes used for specifications, filtering, and dynamic variant characteristics. It provides a flexible system to add new product features without altering the database schema.

**Why it exists:**

* To allow dynamic, extensible attributes for products and variants
* To support filtering and faceted search on product listings
* To enforce attribute types and required fields per business rules

**Key relationships:**

* AttributeValues reference Attributes via `attribute_id`
* ProductVariantAttribute associates Attributes (via AttributeValue) to ProductVariants

---

## Columns Definition Table

| Name          | Type                                     | Nullable | Description                                      | Notes / Business Rule              |
| ------------- | ---------------------------------------- | -------- | ------------------------------------------------ | ---------------------------------- |
| id            | BIGINT                                   | NO       | Primary key for the attribute                    | Auto-incremented                   |
| name          | VARCHAR(255)                             | NO       | Name of the attribute                            | Required                           |
| type          | ENUM('text','number','boolean','select') | NO       | Type of the attribute                            | Controls validation and input type |
| display_label | VARCHAR(255)                             | YES      | Human-readable label for UI                      | Optional                           |
| is_filterable | BOOLEAN                                  | NO       | Indicates if attribute can be used for filtering | Default FALSE                      |
| is_required   | BOOLEAN                                  | NO       | Indicates if attribute is mandatory for variant  | Default FALSE                      |
| created_at    | DATETIME                                 | NO       | Record creation timestamp                        | Default CURRENT_TIMESTAMP          |
| updated_at    | DATETIME                                 | NO       | Last update timestamp                            | Auto-updated on modification       |

---

## Keys & Indexes

| Type | Columns | Notes / Purpose               |
| ---- | ------- | ----------------------------- |
| PK   | id      | Primary key for the attribute |

---

## Constraints & Rules

* **Type enforcement:** `type` determines validation and allowed values
* **Filterable flag:** `is_filterable` indicates if attribute is usable for faceted search
* **Required flag:** `is_required` determines mandatory presence for variants
* **Uniqueness:** `name` should be unique at the application level to prevent confusion

**Notes:**

* Supports flexible, extensible product specification system
* Attributes are linked to ProductVariants through AttributeValues
* Application layer ensures proper type validation and business logic enforcement
