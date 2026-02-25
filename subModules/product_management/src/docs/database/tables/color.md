# Color Table Documentation

## Table Summary

**Purpose:**
The `Color` table stores standardized color options for product variants. It allows consistent representation of colors across products and variants, and optionally provides visual assets for UI display.

**Why it exists:**

* To provide a controlled list of colors for product variants
* To enable filtering and search by color
* To store optional hex codes and images for frontend rendering

**Key relationships:**

* ProductVariants may reference a Color via `color_id`

---

## Columns Definition Table

| Name       | Type         | Nullable | Description                              | Notes / Business Rule        |
| ---------- | ------------ | -------- | ---------------------------------------- | ---------------------------- |
| id         | BIGINT       | NO       | Primary key for the color                | Auto-incremented             |
| name       | VARCHAR(100) | NO       | Color name                               | Required                     |
| hex_code   | CHAR(7)      | YES      | Optional hex code for UI/branding        | Format: `#RRGGBB`            |
| image_url  | VARCHAR(255) | YES      | Optional color swatch or reference image | Optional                     |
| is_active  | BOOLEAN      | NO       | Indicates if the color is active         | Default TRUE                 |
| created_at | DATETIME     | NO       | Record creation timestamp                | Default CURRENT_TIMESTAMP    |
| updated_at | DATETIME     | NO       | Last update timestamp                    | Auto-updated on modification |

---

## Keys & Indexes

| Type | Columns | Notes / Purpose           |
| ---- | ------- | ------------------------- |
| PK   | id      | Primary key for the color |

---

## Constraints & Rules

* **Soft delete:** Not implemented; colors are deactivated via `is_active`
* **Status/active flag:** `is_active` controls availability
* **Uniqueness:** `name` is expected to be unique (enforced at application level if needed)

**Notes:**

* This table is referenced by ProductVariant for consistent specification
* Optional hex code and image_url fields allow frontend flexibility
* Color entries are expected to change infrequently
