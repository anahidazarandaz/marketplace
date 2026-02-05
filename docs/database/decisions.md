# Database Design Decisions, Trade-offs, and Limitations

This document outlines the key design decisions, trade-offs, and known limitations that guided the database schema for the Product Management System. It provides insight into **why certain modeling choices were made**, ensuring maintainability, scalability, and clarity for developers and reviewers.

---

## 1. Dynamic Attribute System vs Static Columns

**Decision:** Use a flexible attribute–value system (`Attribute`, `AttributeValue`, `ProductVariantAttribute`) rather than fixed columns for each product specification.

**Rationale:**

* Products can have widely varying specifications (RAM, storage, color, size, custom features).
* Static columns would require schema changes whenever a new attribute is added.
* Dynamic system allows filtering, faceted search, and extensibility without altering tables.

**Trade-offs:**

* Joins increase query complexity and may slightly affect performance for read-heavy operations.
* Validation and type enforcement must be handled at the application layer.

**Alternative Considered:** Static columns for common attributes, but rejected due to poor scalability and inflexibility.

---

## 2. Product vs ProductVariant Separation

**Decision:** Separate `Product` (conceptual item) from `ProductVariant` (sellable SKU).

**Rationale:**

* Enables multiple SKUs per product without duplicating shared product-level data.
* Supports variant-specific pricing, brand, attributes, and images.
* Aligns with real-world commerce and inventory practices.

**Trade-offs:**

* Queries that need product + variant data require joins.
* Additional table increases complexity for simple CRUD operations.

---

## 3. Soft Delete Strategy

**Decision:** Implement soft delete using `is_deleted`, `deleted_at`, and `deleted_by`.

**Rationale:**

* Preserves historical data for auditing.
* Prevents accidental data loss.
* Enables potential recovery and analytics.

**Trade-offs:**

* Requires application-level filtering of deleted records.
* Indexes on `is_deleted` increase storage and slight overhead for write operations.

---

## 4. Controlled Denormalization

**Decision:** Certain fields (e.g., `Category.level`, `Product.has_variant`) are denormalized.

**Rationale:**

* Reduces expensive joins for frequently queried information.
* Optimizes read performance for catalog browsing and filtering.

**Trade-offs:**

* Application must maintain consistency when related data changes.
* Slight risk of redundant or outdated data if not managed properly.

---

## 5. SEO-Ready Data at Entity Level

**Decision:** Store SEO fields (`slug`, `meta_title`, `meta_description`) directly in products and categories.

**Rationale:**

* Simplifies integration with frontend and search services.
* Avoids additional joins or lookup tables for high-frequency reads.

**Trade-offs:**

* Slight increase in storage per entity.
* Optional fields may remain null for some records.

---

## 6. Hierarchical Categories with Level Tracking

**Decision:** Categories support self-referencing parent-child relationships with an explicit `level` column.

**Rationale:**

* Allows unlimited nesting of categories.
* Improves query performance by avoiding deep recursive computations.
* Simplifies sorting and tree traversal logic.

**Trade-offs:**

* Level tracking must be maintained on insert/update.
* Application logic must enforce business rules regarding maximum depth.

---

## 7. Indexing Decisions

**Decision:** Add indexes based on expected query patterns.

**Rationale:**

* Indexes on foreign keys, `is_deleted`, and common filter fields optimize read-heavy operations.
* Supports catalog browsing, filtering by attributes, category, brand, and specification dimensions.

**Trade-offs:**

* Indexes consume additional storage.
* Write operations are slightly slower due to index maintenance.
* Must monitor query patterns and adjust indexes as usage evolves.

---

## 8. Known Limitations

* Inventory management, pricing rules, and discounts are not handled in this schema.
* Localization and multi-currency support are out of scope.
* Application layer is responsible for enforcing attribute value type consistency.
* Complex reporting and analytics may require additional denormalized or materialized views.

---

## Summary

This design balances **extensibility, performance, and maintainability**. Each decision was made intentionally with a clear rationale and documented trade-offs. The schema provides a stable, scalable foundation for a Product Management System, while leaving room for future growth and additional capabilities.
