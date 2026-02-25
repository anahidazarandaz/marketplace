# ProductVariant Table Documentation

## Table Summary

**Purpose:**
The `ProductVariant` table represents sellable SKUs of a product. Each variant defines pricing, physical properties, brand, color, storage, RAM, and other specific attributes.

**Why it exists:**

* To model multiple sellable versions of a single product
* To separate variant-specific data from shared product-level data
* To support inventory, pricing, and filtering at the variant level

**Key relationships:**

* Belongs to one Product (`product_id`)
* May reference Brand, Color, Storage, and RAM
* Linked to Attributes via `ProductVariantAttribute` pivot table
* Images may reference variant or product level

---

## Columns Definition Table

| Name            | Type          | Nullable | Description                           | Notes / Business Rule                          |
| --------------- | ------------- | -------- | ------------------------------------- | ---------------------------------------------- |
| id              | BIGINT        | NO       | Primary key for the variant           | Auto-incremented                               |
| product_id      | BIGINT        | NO       | References the parent product         | FK to Product.id; required                     |
| sku             | VARCHAR(191)  | NO       | Stock Keeping Unit, unique identifier | Required; must be unique                       |
| variant_label   | VARCHAR(255)  | NO       | Human-readable label for the variant  | Required                                       |
| status          | ENUM          | NO       | Variant lifecycle status              | Values: `Active`, `Inactive`; Default `Active` |
| price_reference | DECIMAL(20,4) | NO       | Reference price for the variant       | Required                                       |
| weight          | DECIMAL(10,2) | NO       | Weight of the variant                 | Default 0                                      |
| brand_id        | BIGINT        | YES      | Optional brand association            | FK to Brand.id; nullable                       |
| color_id        | BIGINT        | YES      | Optional color association            | FK to Color.id; nullable                       |
| storage_id      | BIGINT        | YES      | Optional storage association          | FK to Storage.id; nullable                     |
| ram_id          | BIGINT        | YES      | Optional RAM association              | FK to Ram.id; nullable                         |
| created_at      | DATETIME      | NO       | Record creation timestamp             | Default CURRENT_TIMESTAMP                      |
| created_by      | BIGINT        | YES      | User ID who created the record        | Optional                                       |
| updated_at      | DATETIME      | NO       | Last update timestamp                 | Auto-updated on modification                   |
| updated_by      | BIGINT        | YES      | User ID who last updated the record   | Optional                                       |
| is_deleted      | BOOLEAN       | NO       | Soft delete flag                      | Default FALSE                                  |
| deleted_by      | BIGINT        | YES      | User ID who deleted the record        | Nullable                                       |
| deleted_at      | DATETIME      | YES      | Deletion timestamp                    | Nullable                                       |

---

## Keys & Indexes

| Type   | Columns        | Notes / Purpose                             |
| ------ | -------------- | ------------------------------------------- |
| PK     | id             | Primary key for the variant                 |
| FK     | product_id     | References Product.id                       |
| FK     | brand_id       | References Brand.id                         |
| FK     | color_id       | References Color.id                         |
| FK     | storage_id     | References Storage.id                       |
| FK     | ram_id         | References Ram.id                           |
| Index  | idx_product_id | Optimizes queries filtering by product      |
| Index  | idx_brand_id   | Optimizes queries filtering by brand        |
| Index  | idx_color_id   | Optimizes queries filtering by color        |
| Index  | idx_storage_id | Optimizes queries filtering by storage      |
| Index  | idx_ram_id     | Optimizes queries filtering by RAM          |
| Index  | idx_is_deleted | Optimizes queries excluding deleted records |
| Unique | sku            | Ensures SKU uniqueness                      |

---

## Constraints & Rules

* **Uniqueness:** `sku` must be unique
* **Foreign Keys:** `product_id`, `brand_id`, `color_id`, `storage_id`, `ram_id`
* **Soft delete:** `is_deleted` flag used instead of hard deletion
* **Status constraint:** `status` values limited to `Active`, `Inactive`
* **Logical rules:**

    * `product_id` must always exist
    * Optional FK fields may be NULL if variant does not use that property
    * `price_reference` should be non-negative (application-enforced)

**Notes:**

* This table is central to variant-based product modeling.
* Denormalization (like `has_variant` in Product) depends on existence of ProductVariant rows.
* Attribute relationships managed via pivot table `ProductVariantAttribute`.
* Images can attach either to Product or Variant, allowing flexible display options.
