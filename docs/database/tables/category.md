# Category Table Documentation

## Table Summary

**Purpose:**
The `Category` table represents a hierarchical classification system used to organize products in the catalog. It enables nested categories and logical grouping of products for browsing, filtering, and SEO purposes.

**Why it exists:**

* To structure the product catalog in a tree-like hierarchy.
* To allow categories to be self-referential for nested organization.
* To store metadata (SEO, sort order) related to categories.

**Key relationships:**

* Self-referencing: `parent_id` points to another `Category`.
* Products reference Category via `category_id`.

---

## Columns Definition Table

| Name             | Type         | Nullable | Description                                      | Notes / Business Rule             |
| ---------------- | ------------ | -------- | ------------------------------------------------ | --------------------------------- |
| id               | BIGINT       | NO       | Primary key, unique identifier for each category | Auto-incremented                  |
| name             | VARCHAR(255) | NO       | Human-readable category name                     | Required                          |
| slug             | VARCHAR(199) | NO       | URL-friendly unique string                       | Must be unique                    |
| description      | TEXT         | YES      | Optional detailed description of the category    | Optional                          |
| parent_id        | BIGINT       | YES      | References parent category for hierarchy         | Nullable for top-level categories |
| level            | TINYINT      | NO       | Depth in hierarchy                               | Denormalized for query efficiency |
| is_active        | BOOLEAN      | NO       | Active status of the category                    | Default TRUE                      |
| sort_order       | INT          | NO       | Order index for display                          | Default 0                         |
| meta_title       | VARCHAR(255) | YES      | SEO meta title                                   | Optional                          |
| meta_description | TEXT         | YES      | SEO meta description                             | Optional                          |
| created_at       | DATETIME     | NO       | Record creation timestamp                        | Default CURRENT_TIMESTAMP         |
| created_by       | BIGINT       | YES      | User ID who created the record                   | Optional                          |
| updated_at       | DATETIME     | NO       | Last update timestamp                            | Auto-updated on modification      |
| updated_by       | BIGINT       | YES      | User ID who last updated record                  | Optional                          |
| is_deleted       | BOOLEAN      | NO       | Soft delete flag                                 | Default FALSE                     |
| deleted_by       | BIGINT       | YES      | User ID who deleted the record                   | Nullable                          |
| deleted_at       | DATETIME     | YES      | Deletion timestamp                               | Nullable                          |

---

## Keys & Indexes

| Type   | Columns        | Notes / Purpose                            |
| ------ | -------------- | ------------------------------------------ |
| PK     | id             | Primary key for category                   |
| FK     | parent_id      | Self-referencing hierarchy                 |
| Index  | idx_parent_id  | Optimize queries filtering by parent_id    |
| Index  | idx_is_deleted | Optimize queries excluding deleted records |
| Unique | slug           | Ensure SEO-friendly URL uniqueness         |

---

## Constraints & Rules

* **Uniqueness:** `slug` must be unique
* **Self-referencing:** `parent_id` references `Category.id`
* **Soft delete:** `is_deleted` flag used instead of hard deletion
* **Level consistency:** `level` field should reflect depth; enforced at application layer
* **Status enums / booleans:** `is_active` used to manage visibility
* **Logical constraints:** Top-level categories have `parent_id = NULL`

**Notes:**

* Category hierarchy is expected to be relatively stable; updates are infrequent.
* `level` is denormalized for performance; calculated by application logic on insertion/update.
* Soft delete allows historical reference and safe recovery.
