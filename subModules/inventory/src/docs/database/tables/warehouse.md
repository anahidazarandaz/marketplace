# Warehouse Table Documentation

## Table Summary

**Purpose:** The `Warehouse` table defines the physical locations where inventory is stored. It serves as the top-level container for all inventory operations.

**Why it exists:**
* To define distinct physical boundaries for stock.
* To enable multi-warehouse inventory distribution.
* To assign management responsibility (manager) to a facility.

**Key relationships:**
* Has many `WarehouseLocation`.
* Has many `InventoryStock`.
* Has many `StockTransaction`.

---

## Columns Definition Table

| Name        | Type         | Nullable | Description                       | Notes / Business Rule                     |
| ----------- | ------------ | -------- | --------------------------------- | ----------------------------------------- |
| id          | INT       | NO       | Primary key                       | Auto-incremented                          |
| title       | VARCHAR(255) | NO       | Name of the warehouse             | Required (e.g., "Tehran Central Hub")     |
| code        | VARCHAR(50)  | NO       | Unique warehouse identifier       | Unique, used for integration              |
| address     | VARCHAR(255) | YES      | Physical address                  | Optional                                  |
| postal_code | VARCHAR(10)  | YES      | Postal code                       | Optional                                  |
| latitude    | DECIMAL(10,8)| YES      | Geographic latitude              | Used for mapping/logistics                |
| longitude   | DECIMAL(11,8)| YES      | Geographic longitude             | Used for mapping/logistics                |
| manager_id  | INT       | NO       | ID of the warehouse manager      | FK to User table                          |
| is_active   | BOOLEAN      | NO       | Active status flag               | Default TRUE                              |
| is_deleted  | BOOLEAN      | NO       | Soft delete flag                  | Default FALSE                              |
| deleted_by  | INT       | YES      | User who deleted the warehouse   | Nullable                                  |
| deleted_at  | DATETIME     | YES      | Deletion timestamp               | Nullable                                  |

---

## Keys & Indexes

| Type   | Columns | Notes / Purpose                |
| ------ | ------- | ------------------------------ |
| PK     | id      | Primary key                    |
| Unique | code    | Ensures unique warehouse code  |

---

## Constraints & Rules

* **Uniqueness:** `code` must be unique across the system.
* **Soft Delete:** Records are marked `is_deleted = 1` instead of being removed.
* **Manager:** A manager must be assigned upon creation.

