# Business Rules and Data Integrity

This document outlines the **core business rules and data integrity constraints** enforced by the Product Management System database. The aim is to provide a clear understanding of rules that ensure correctness, prevent conflicts, and maintain consistency across products, variants, categories, and attributes.

---

## 1. Product and ProductVariant Rules

* **Variant must belong to a Product**

    * `product_id` in `ProductVariant` is NOT NULL.
    * Ensures every SKU is associated with a logical product.

* **Product may exist without variants**

    * `has_variant` flag indicates whether variants exist.
    * Allows drafts or concept products without active SKUs.

* **SKU Uniqueness**

    * `sku` in `ProductVariant` is UNIQUE.
    * Prevents duplicate sellable identifiers.

* **Variant Status**

    * Allowed values: `Active`, `Inactive`.
    * Status controls whether the variant is available for commerce or display.

* **Product Status**

    * Allowed values: `Draft`, `Published`, `Archived`.
    * Governs product lifecycle and visibility.

---

## 2. Category Rules

* **Self-referencing hierarchy**

    * `parent_id` references `Category.id`.
    * Enables tree structure for categories.

* **Category level**

    * `level` explicitly tracks depth in hierarchy.
    * Application logic may enforce maximum depth to prevent overly deep trees.

* **Category association**

    * A product may belong to zero or one category.
    * Allows uncategorized or draft products.

---

## 3. Attribute Rules

* **Attribute Types**

    * Allowed types: `text`, `number`, `boolean`, `select`.
    * Enforced at the application level to maintain consistency.

* **Attribute Values**

    * `AttributeValue` must reference an existing `Attribute`.
    * Both `value_text` and `value_numeric` are optional but at least one must be used according to the attribute type.

* **Variant–Attribute Association**

    * `ProductVariantAttribute` links a variant to one or more attribute values.
    * Ensures dynamic specifications are consistently applied to SKUs.

---

## 4. Soft Delete Constraints

* All tables with `is_deleted` must have queries filter out deleted records.
* `deleted_at` and `deleted_by` track the deletion history.
* Application logic ensures that soft-deleted entities are not inadvertently used in active processes.

---

## 5. Media Rules

* `ProductImage` may reference either a `Product` or a `ProductVariant`.
* Each image may be marked as `is_primary` or `is_thumbnail`.
* `sort_order` determines display order in galleries.

---

## 6. Brand, Color, Storage, RAM

* Variants may optionally reference one Brand, Color, Storage, and RAM.
* Ensures consistency across variants by standardizing reference tables.
* Application logic should prevent conflicting specifications for the same variant.

---

## 7. Summary of Integrity Principles

* **Referential Integrity:** All foreign keys are enforced at the database level.
* **Uniqueness:** SKU, slugs, and other unique identifiers prevent duplication.
* **Consistency:** Status, attribute, and category rules maintain predictable behavior.
* **Auditability:** Soft delete fields provide traceability for all deletions.
* **Flexibility:** Dynamic attributes allow schema extensibility without compromising integrity.

These rules collectively ensure that the Product Management System database is **robust, consistent, and reliable** while supporting complex catalog structures and dynamic product specifications.
