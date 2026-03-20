# WarehouseLocation Table Documentation

## Table Summary

**Purpose:** The `WarehouseLocation` table defines the hierarchical structure within a warehouse (Zone, Aisle, Shelf, Bin).

**Why it exists:**
* To enable precise tracking of where items are stored.
* To support efficient picking and put-away workflows.
* To organize warehouse space logically.

**Key relationships:**
* Belongs to a `Warehouse`.
* Self-references to allow parent-child relationships (e.g., Shelf inside Aisle).

---

## Columns Definition Table

| Name        | Type    | Nullable | Description                     | Notes / Business Rule                         |
| ----------- | ------- | -------- | ------------------------------- | --------------------------------------------- |
| id          | INT  | NO       | Primary key                     | Auto-incremented                              |
| warehouse_id| INT  | NO       | Parent warehouse                | FK to Warehouse.id                            |
| parent_id   | INT  | YES      | Parent location (for hierarchy) | FK to WarehouseLocation.id                    |
| code        | VARCHAR(50) | NO    | Location code (e.g., "A-01-02") | Unique within warehouse (app level)           |
| name        | VARCHAR(255) | NO   | Human-readable name             | e.g., "Zone A", "Shelf 2"                     |
| type        | ENUM    | NO       | Type of location                | Values: `zone`, `aisle`, `shelf`, `bin`      |
| is_active   | BOOLEAN | NO       | Active status                   | Default TRUE                                  |
| created_at  | DATETIME| NO       | Creation timestamp              | Default CURRENT_TIMESTAMP                     |

---

## Keys & Indexes

| Type | Columns             | Notes / Purpose                           |
| ---- | ------------------- | ----------------------------------------- |
| PK   | id                  | Primary key                               |
| FK   | warehouse_id        | References Warehouse.id                   |
| FK   | parent_id           | References WarehouseLocation.id (Self)    |
| Index| idx-warehouse_location-warehouse_id | Fast filtering by warehouse |
| Index| idx-warehouse_location-parent_id    | Fast hierarchy traversal |

---

## Constraints & Rules

* **Hierarchy:** `parent_id` can be null for top-level locations (e.g., Zones).
* **Type Enforcement:** `type` must be one of the predefined enum values.
