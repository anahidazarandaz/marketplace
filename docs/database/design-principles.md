# Design Principles & Assumptions

This document outlines the core design principles, architectural decisions, and underlying assumptions that guided the database schema design. These principles ensure scalability, maintainability, and long-term flexibility of the product management system.

---

## 1. Product–Variant Separation

**Principle:** Products are modeled separately from their sellable variants.

* A **Product** represents a logical, conceptual item in the catalog.
* A **Product Variant** represents a concrete, sellable SKU with its own pricing reference, specifications, and attributes.

**Rationale:**

* Supports products with multiple SKUs (e.g., different colors, storage, RAM)
* Prevents duplication of shared product-level data
* Aligns with real-world commerce and inventory models

**Assumption:**

* All pricing and commerce-related operations are variant-based, not product-based.

---

## 2. Soft Delete Strategy

**Principle:** Records are not physically deleted from the database.

Instead, entities implement a **soft deletion mechanism** using:

* `is_deleted`
* `deleted_at`
* `deleted_by`

**Rationale:**

* Preserves historical and audit data
* Prevents accidental data loss
* Enables potential data recovery and analytics

**Assumption:**

* Application-level queries must explicitly filter out deleted records
* Hard deletes are reserved for exceptional maintenance scenarios

---

## 3. Hierarchical Category Modeling

**Principle:** Categories support hierarchical organization through self-referencing relationships.

Key characteristics:

* Each category may reference a parent category
* A `level` field explicitly tracks depth in the hierarchy

**Rationale:**

* Enables unlimited nesting of categories
* Improves query performance by avoiding deep recursive calculations
* Simplifies sorting and tree traversal logic

**Assumption:**

* Maximum category depth is controlled at the application level
* Category hierarchy changes are relatively infrequent compared to read operations

---

## 4. Extensible Attribute System

**Principle:** Product specifications are modeled using a flexible attribute–value system rather than fixed schema columns.

The system consists of:

* `Attribute` – defines attribute metadata and behavior
* `AttributeValue` – stores concrete values
* `ProductVariantAttribute` – associates values with variants

**Rationale:**

* Allows introduction of new product attributes without schema changes
* Supports filtering, validation, and required attributes
* Decouples product specifications from core variant structure

**Assumption:**

* Attribute queries may involve joins and are primarily used in read-heavy scenarios
* Attribute definitions change less frequently than attribute values

---

## 5. Controlled Normalization and Denormalization

**Principle:** The schema follows normalization rules while allowing selective, controlled denormalization where justified.

Examples include:

* Storing category `level` explicitly
* Maintaining boolean flags such as `has_variant`
* Embedding SEO metadata directly within core entities

**Rationale:**

* Reduces unnecessary data duplication
* Optimizes performance for common read patterns
* Minimizes complex joins in critical query paths

**Assumption:**

* Denormalized fields are maintained consistently by application logic
* Data correctness is prioritized over write simplicity

---

## 6. SEO-Ready Data Modeling

**Principle:** SEO-related metadata is stored directly at the entity level.

Fields such as:

* `slug`
* `meta_title`
* `meta_description`

are available on products and categories.

**Rationale:**

* Enables direct consumption by frontend and search services
* Avoids additional joins for high-frequency read operations
* Simplifies integration with SEO and marketing tools

**Assumption:**

* SEO metadata is optional and may be managed independently from core product data

---

## 7. Status-Driven Lifecycle Management

**Principle:** Entity lifecycle is explicitly controlled through status fields.

Examples:

* Product status (`Draft`, `Published`, `Archived`)
* Variant status (`Active`, `Inactive`)

**Rationale:**

* Enables controlled publishing workflows
* Supports soft transitions without structural changes
* Prevents accidental exposure of incomplete data

**Assumption:**

* Status transitions are validated at the application or service layer

---

## 8. Performance-Oriented Indexing

**Principle:** Indexes are added based on expected query patterns, not speculation.

Indexing strategy focuses on:

* Foreign key lookups
* Soft delete filtering
* Common filtering dimensions (e.g., category, brand)

**Rationale:**

* Improves read performance for catalog browsing
* Maintains predictable query execution plans

**Assumption:**

* Index strategy may evolve based on real-world usage and monitoring

---

## 9. Separation of Concerns

**Principle:** The database is responsible for data integrity, not business orchestration.

Out-of-scope responsibilities include:

* Pricing rules and discounts
* Inventory management
* Localization and translations
* Order and payment processing

**Assumption:**

* These concerns are handled by separate bounded contexts or services

---

## Summary

The database design prioritizes clarity, extensibility, and correctness over premature optimization. Each structural decision reflects an explicit trade-off, ensuring the schema can evolve alongside changing business requirements while remaining stable and maintainable.
