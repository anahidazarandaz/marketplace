# ProductImage Table Documentation

## Table Summary

**Purpose:**
The `ProductImage` table stores images associated with products and product variants. It supports multiple images per entity and provides metadata for display purposes.

**Why it exists:**

* To enable flexible representation of product and variant images
* To support primary, thumbnail, and sorted image display
* To allow SEO-friendly alt text and optional ordering

**Key relationships:**

* Images may belong to a Product (`product_id`) or a ProductVariant (`variant_id`)

---

## Columns Definition Table

| Name         | Type         | Nullable | Description                     | Notes / Business Rule             |
| ------------ | ------------ | -------- | ------------------------------- | --------------------------------- |
| id           | BIGINT       | NO       | Primary key for the image       | Auto-incremented                  |
| product_id   | BIGINT       | YES      | References parent product       | Nullable; FK to Product.id        |
| variant_id   | BIGINT       | YES      | References parent variant       | Nullable; FK to ProductVariant.id |
| image_url    | VARCHAR(255) | NO       | URL of the image                | Required                          |
| alt_text     | VARCHAR(255) | YES      | SEO-friendly alternative text   | Optional                          |
| sort_order   | INT          | NO       | Sort order of the image         | Default 0                         |
| is_primary   | BOOLEAN      | NO       | Indicates primary display image | Default FALSE                     |
| is_thumbnail | BOOLEAN      | NO       | Indicates thumbnail image       | Default FALSE                     |
| created_at   | DATETIME     | NO       | Record creation timestamp       | Default CURRENT_TIMESTAMP         |
| is_deleted   | BOOLEAN      | NO       | Soft delete flag                | Default FALSE                     |
| deleted_by   | BIGINT       | YES      | User ID who deleted the record  | Nullable                          |
| deleted_at   | DATETIME     | YES      | Deletion timestamp              | Nullable                          |

---

## Keys & Indexes

| Type  | Columns        | Notes / Purpose                            |
| ----- | -------------- | ------------------------------------------ |
| PK    | id             | Primary key for the image                  |
| FK    | product_id     | References Product.id                      |
| FK    | variant_id     | References ProductVariant.id               |
| Index | idx_product_id | Optimize queries filtering by product      |
| Index | idx_variant_id | Optimize queries filtering by variant      |
| Index | idx_is_deleted | Optimize queries excluding deleted records |

---

## Constraints & Rules

* **Soft delete:** `is_deleted` flag used instead of hard deletion
* **Logical rules:**

    * Either `product_id` or `variant_id` must be non-NULL
    * `is_primary` should be unique per product or variant at the application level
    * `sort_order` controls display order
* **SEO / display:** `alt_text` is optional but recommended for accessibility

**Notes:**

* Allows multiple images per entity with primary and thumbnail designation
* Supports flexible frontend rendering and SEO-friendly display
* Soft delete ensures historical reference without data loss
