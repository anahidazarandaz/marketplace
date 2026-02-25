# DiscountItem Table Documentation

## Table Summary

**Purpose:**
The `DiscountItem` table links discounts to specific products, variants, categories, or brands. It allows a single discount to be applied across multiple entities.

**Why it exists:**

* To apply discounts selectively to products, categories, brands, or variants.
* To decouple discount definitions from where they apply.

**Key relationships:**

* Belongs to a Discount (`discount_id`)
* Optionally belongs to Product, Variant, Category, or Brand

---

## Columns Definition Table

| Name        | Type     | Nullable | Description                         | Notes / Business Rule             |
| ----------- | -------- | -------- | ----------------------------------- | --------------------------------- |
| id          | BIGINT   | NO       | Primary key                         | Auto-incremented                  |
| discount_id | BIGINT   | NO       | References discount                 | FK to Discount.id; required       |
| variant_id  | BIGINT   | YES      | Optional variant                    | FK to ProductVariant.id; nullable |
| product_id  | BIGINT   | YES      | Optional product                    | FK to Product.id; nullable        |
| category_id | BIGINT   | YES      | Optional category                   | FK to Category.id; nullable       |
| brand_id    | BIGINT   | YES      | Optional brand                      | FK to Brand.id; nullable          |
| created_at  | DATETIME | NO       | Timestamp when the item was created | Default CURRENT_TIMESTAMP         |

---

## Keys & Indexes

| Type  | Columns         | Notes / Purpose                         |
| ----- | --------------- | --------------------------------------- |
| PK    | id              | Primary key                             |
| FK    | discount_id     | References Discount.id                  |
| FK    | variant_id      | References ProductVariant.id            |
| FK    | product_id      | References Product.id                   |
| FK    | category_id     | References Category.id                  |
| FK    | brand_id        | References Brand.id                     |
| Index | idx_discount_id | Optimizes queries filtering by discount |

---

## Constraints & Rules

* **Foreign keys:** Must reference valid entries if not null.
* **Selective application:** At least one of `variant_id`, `product_id`, `category_id`, or `brand_id` should be non-null to apply discount.
* **Soft delete:** Managed via the discount itself (`Discount.is_active`) rather than `DiscountItem`.