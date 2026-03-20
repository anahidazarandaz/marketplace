# High-Level ERD Description

This document provides a high-level, conceptual overview of the relationships between core entities in the Inventory Management System database.

---

## Core Entity Relationships

### Warehouse ↔ WarehouseLocation
*A* `Warehouse` *can have* **zero or many WarehouseLocations**.
*A* `WarehouseLocation` *must belong to exactly* **one Warehouse**.

**Relationship Type:** One-to-Many
**Description:** Defines the physical structure of a storage facility. Locations can be nested (e.g., a Zone contains Aisles) via a self-referencing relationship on `WarehouseLocation`.

### Warehouse ↔ InventoryStock
*A* `Warehouse` *can have* **zero or many InventoryStock** records.
*A* `InventoryStock` *must belong to exactly* **one Warehouse**.

**Relationship Type:** One-to-Many
**Description:** This table acts as the current snapshot of stock levels for each product variant within a specific warehouse.

### ProductVariant ↔ InventoryStock
*A* `ProductVariant` *can appear in* **zero or many InventoryStock** records (one per warehouse).
*A* `InventoryStock` *must reference exactly* **one ProductVariant**.

**Relationship Type:** One-to-Many
**Description:** Links the catalog definition (ProductVariant) to its physical inventory quantities across different warehouses.

### InventoryStock ↔ InventoryLocationMapping
*A* `InventoryStock` *can have* **zero or many InventoryLocationMappings**.
*A* `InventoryLocationMapping` *must reference exactly* **one InventoryStock** (implicitly via warehouse + variant).

**Relationship Type:** One-to-Many (Logical)
**Description:** Breaks down the aggregate stock in `InventoryStock` into specific bins or shelves. Note that while there isn't a direct FK to `InventoryStock`, the unique constraint on `(warehouse_id, variant_id, location_id)` logically binds them.

### Warehouse ↔ StockTransaction
*A* `Warehouse` *can have* **zero or many StockTransactions**.
*A* `StockTransaction` *must belong to exactly* **one Warehouse**.

**Relationship Type:** One-to-Many
**Description:** Records every movement of stock into or out of a warehouse.

### StockMovement ↔ Warehouse (Source & Destination)
*A* `StockMovement` *references exactly one* **Source Warehouse** (`from_warehouse_id`).
*A* `StockMovement` *references exactly one* **Destination Warehouse** (`to_warehouse_id`).

**Relationship Type:** Many-to-One (Twice)
**Description:** Facilitates the transfer of stock between two distinct warehouses. Both FKs point to the `Warehouse` table.

### InventorySerial ↔ Warehouse
*A* `InventorySerial` *must belong to exactly* **one Warehouse**.

**Relationship Type:** Many-to-One
**Description:** Tracks the current location of a specific serialized item.

### StockCount ↔ Warehouse
*A* `StockCount` *must belong to exactly* **one Warehouse**.

**Relationship Type:** Many-to-One
**Description:** Audit events are performed within the scope of a specific physical warehouse.

---

## Relationship Summary

* Warehouse → WarehouseLocation (1:N)
* WarehouseLocation → WarehouseLocation (1:N, self-referencing)
* Warehouse → InventoryStock (1:N)
* ProductVariant → InventoryStock (1:N)
* Warehouse → InventoryLocationMapping (1:N)
* ProductVariant → InventoryLocationMapping (1:N)
* WarehouseLocation → InventoryLocationMapping (1:N)
* Warehouse → StockTransaction (1:N)
* Warehouse → StockMovement (1:N, as Source)
* Warehouse → StockMovement (1:N, as Destination)
* Warehouse → InventorySerial (1:N)
* Warehouse → StockCount (1:N)

---

## Notes

* **Soft Deletes:** `Warehouse` and `InventorySerial` utilize soft deletes. Relationships remain valid even for deleted records to preserve transaction history.
* **Location Mapping:** The `InventoryLocationMapping` is the intersection of Warehouse, Variant, and Location, enabling precise stock tracking.
