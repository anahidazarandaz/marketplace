# Brand Table Documentation

## Table Summary

**Purpose:**
The `Brand` table stores information about product brands. It provides a reference for products and variants, allowing filtering, branding, and marketing association.

**Why it exists:**

* To standardize brand information across the catalog
* To enable filtering and search by brand
* To support marketing, SEO, and display purposes

**Key relationships:**

* ProductVariants may reference a Brand via `brand_id`

---

## Columns Definition Table

| Name        | Type         | Nullable | Description                       | Notes / Business Rule        |
| ----------- | ------------ | -------- | --------------------------------- | ---------------------------- |
| id          | BIGINT       | NO       | Primary key                       | Auto-incremented             |
| name        | VARCHAR(255) | NO       | Brand name                        | Required                     |
| slug        | VARCHAR(191) | NO       | URL-friendly unique string        | Must be unique               |
| logo        | VARCHAR(255) | YES      | Brand logo URL                    | Optional                     |
| description | TEXT         | YES      | Detailed description of the brand | Optional                     |
| is_active   | BOOLEAN      | NO       | Active status of the brand        | Default TRUE                 |
| created_at  | DATETIME     | NO       | Record creation timestamp         | Default CURRENT_TIMESTAMP    |
| created_by  | BIGINT       | YES      | User ID who created the record    | Optional                     |
| updated_at  | DATETIME     | NO       | Last update timestamp             | Auto-updated on modification |
| updated_by  | BIGINT       | YES      | User ID who last updated record   | Optional                     |
| is_deleted  | BOOLEAN      | NO       | Soft delete flag                  | Default FALSE                |
| deleted_by  | BIGINT       | YES      | User ID who deleted the record    | Nullable                     |
| deleted_at  | DATETIME     | YES      | Deletion timestamp                | Nullable                     |

---

## Keys & Indexes

| Type   | Columns        | Notes / Purpose                            |
| ------ | -------------- | ------------------------------------------ |
| PK     | id             | Primary key for the brand                  |
| Index  | idx_is_deleted | Optimize queries excluding deleted records |
| Unique | slug           | Ensure SEO-friendly URL uniqueness         |

---

## Constraints & Rules

* **Uniqueness:** `slug` must be unique
* **Soft delete:** `is_deleted` flag used instead of hard deletion
* **Status/active flag:** `is_active` controls visibility

**Notes:**

* Brand table is referenced by ProductVariant.
* Soft delete ensures historical records are preserved.
* `is_active` allows temporary deactivation without deleting data.
