# High-Level ERD Description

This document provides a high-level, conceptual overview of the relationships between core entities in the database. It is intended to explain **how entities relate to each other**, without focusing on physical implementation details such as column types or indexes.

---

## Core Entity Relationships

### Product ↔ ProductVariant

* A **Product** can have **zero or many Product Variants**.
* A **Product Variant** must belong to exactly **one Product**.

**Relationship Type:** One-to-Many

**Description:**
The Product entity represents shared, conceptual information, while ProductVariant represents concrete, sellable SKUs. This separation allows a single product definition to support multiple variations differing by specifications such as brand, color, storage, RAM, and other attributes.

---

### Category ↔ Category (Self-Referencing)

* A **Category** may have **one parent category**.
* A **Category** may have **zero or many child categories**.

**Relationship Type:** Self-referencing One-to-Many

**Description:**
Categories are organized in a hierarchical tree structure using a self-referencing relationship. This enables flexible categorization and unlimited nesting, allowing products to be grouped at different levels of abstraction.

---

### Category ↔ Product

* A **Category** may contain **zero or many Products**.
* A **Product** may belong to **one Category**.

**Relationship Type:** One-to-Many

**Description:**
This relationship enables logical grouping of products within the catalog. Category assignment is optional to allow draft or uncategorized products during early lifecycle stages.

---

### ProductVariant ↔ Attribute (via AttributeValue)

* A **Product Variant** may have **zero or many Attributes**.
* An **Attribute Value** may be associated with **zero or many Product Variants**.

**Relationship Type:** Many-to-Many (via pivot tables)

**Description:**
Product specifications are implemented through a flexible attribute system. Variants are linked to concrete attribute values using an associative (pivot) table, allowing dynamic extension of specifications without schema changes.

---

### Product ↔ ProductImage

* A **Product** may have **zero or many Images**.

**Relationship Type:** One-to-Many

**Description:**
Images associated directly with a product are typically used for shared visuals such as general product photos or marketing assets.

---

### ProductVariant ↔ ProductImage

* A **Product Variant** may have **zero or many Images**.

**Relationship Type:** One-to-Many

**Description:**
Variant-level images allow representation of specific variations (e.g., color-specific images) without duplicating product-level assets.

---

### Brand ↔ ProductVariant

* A **Brand** may be associated with **zero or many Product Variants**.
* A **Product Variant** may reference **one Brand**.

**Relationship Type:** One-to-Many

**Description:**
Brand association is applied at the variant level to support scenarios where branding differs between variants or is optional.

---

### Color / Storage / RAM ↔ ProductVariant

* Each of these entities may be associated with **zero or many Product Variants**.
* A **Product Variant** may reference **one instance** of each.

**Relationship Type:** One-to-Many

**Description:**
These entities represent standardized specification dimensions. Modeling them as separate reference tables ensures consistency, reusability, and efficient filtering.

---

## Relationship Summary

* Product → ProductVariant (1:N)
* Category → Category (1:N, self-referencing)
* Category → Product (1:N)
* ProductVariant → AttributeValue (N:M)
* Product → ProductImage (1:N)
* ProductVariant → ProductImage (1:N)
* Brand → ProductVariant (1:N)
* Color / Storage / RAM → ProductVariant (1:N)

---

## Notes

* All relationships are enforced via foreign keys at the database level.
* Soft-deleted records are excluded at the application layer.
* This ERD description focuses on logical relationships; physical optimization details are documented separately.

A visual ERD diagram will be added to complement this conceptual overview.
