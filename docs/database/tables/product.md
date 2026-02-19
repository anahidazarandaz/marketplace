# Product Table Documentation

## Table Summary

**Purpose:**
The `Product` table represents the conceptual product entity within the catalog. It stores shared product-level information, metadata, and categorization details, separate from concrete sellable variants.

**Why it exists:**

* To define core product details independent of variants
* To support catalog organization and SEO-related metadata
* To provide a base for variant-based product modeling

**Key relationships:**

* Many Products belong to one Category (`category_id`)
* Products may have zero or more ProductVariants

---

## Columns Definition Table

| Name              | Type         | Nullable | Description                                | Notes / Business Rule                                     |
| ----------------- | ------------ | -------- | ------------------------------------------ | --------------------------------------------------------- |
| id                | BIGINT       | NO       | Primary key for the product                | Auto-incremented                                          |
| name              | VARCHAR(255) | NO       | Product name                               | Required                                                  |
| slug              | VARCHAR(191) | NO       | URL-friendly unique string                 | Must be unique for SEO                                    |
| description       | TEXT         | YES      | Detailed description of the product        | Optional                                                  |
| short_description | TEXT         | YES      | Short description for listings or previews | Optional                                                  |
| status            | ENUM         | NO       | Product lifecycle status                   | Values: `Draft`, `Published`, `Archived`; Default `Draft` |
| has_variant       | BOOLEAN      | NO       | Indicates if product has variants          | Default FALSE; optimized for query efficiency             |
| category_id       | BIGINT       | YES      | References the category of the product     | Nullable; foreign key to `Category.id`                    |
| meta_title        | VARCHAR(255) | YES      | SEO meta title                             | Optional                                                  |
| meta_description  | TEXT         | YES      | SEO meta description                       | Optional                                                  |
| created_at        | DATETIME     | NO       | Record creation timestamp                  | Default CURRENT_TIMESTAMP                                 |
| created_by        | BIGINT       | YES      | User ID who created the record             | Optional                                                  |
| updated_at        | DATETIME     | NO       | Last update timestamp                      | Auto-updated on modification                              |
| updated_by        | BIGINT       | YES      | User ID who last updated the record        | Optional                                                  |
| is_deleted        | BOOLEAN      | NO       | Soft delete flag                           | Default FALSE                                             |
| deleted_by        | BIGINT       | YES      | User ID who deleted the record             | Nullable                                                  |
| deleted_at        | DATETIME     | YES      | Deletion timestamp                         | Nullable                                                  |

---

## Keys & Indexes

| Type   | Columns         | Notes / Purpose                             |
| ------ | --------------- | ------------------------------------------- |
| PK     | id              | Primary key for the product                 |
| FK     | category_id     | References `Category.id`                    |
| Index  | idx_category_id | Optimizes queries filtering by category     |
| Index  | idx_is_deleted  | Optimizes queries excluding deleted records |
| Unique | slug            | Ensures SEO-friendly URL uniqueness         |

---

## Constraints & Rules

* **Uniqueness:** `slug` must be unique
* **Foreign Key:** `category_id` references `Category.id`
* **Soft delete:** `is_deleted` flag used instead of hard deletion
* **Status constraint:** `status` values limited to `Draft`, `Published`, `Archived`
* **Logical rules:**

    * `has_variant` should reflect whether associated ProductVariants exist
    * `category_id` may be NULL for uncategorized products

**Notes:**

* Soft delete preserves historical and audit data.
* SEO metadata allows direct consumption by frontend and marketing tools.
* `has_variant` is denormalized for query optimization and read performance.
