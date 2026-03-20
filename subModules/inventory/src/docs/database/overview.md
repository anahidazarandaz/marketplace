# Database Overview

## Purpose

This database is designed to support a **comprehensive Inventory and Warehouse Management System**. It enables precise tracking of stock quantities across multiple locations, management of serial numbers for high-value items, and a complete audit trail of all inventory movements. The system supports complex warehouse structures, inter-warehouse transfers, and rigorous stock counting processes.

---

## Domain

**Domain:** Inventory & Warehouse Management

The database operates within the context of logistics and supply chain, where:
* Inventory is distributed across multiple physical warehouses.
* Stock levels are dynamic and influenced by purchases, sales, transfers, and adjustments.
* Traceability (via serial numbers) and accuracy (via stock counts) are paramount.
* Locations within a warehouse are hierarchical to optimize storage and retrieval.

---

## Database Type & Technology

* **Database Type:** Relational Database
* **Target Engine:** MySQL (InnoDB)
* **Design Approach:** Hybrid of Transactional (Event Sourcing) and State (Snapshot) modeling.

Relational modeling is chosen to ensure ACID compliance for stock updates, preventing overselling and ensuring data consistency during high-concurrency operations.

---

## Core Concepts

### Warehouse
Represents a physical facility where inventory is stored. It contains hierarchical locations and acts as the primary container for stock aggregation.

### WarehouseLocation
Represents a specific storage point within a warehouse (Zone, Aisle, Shelf, or Bin). Supports hierarchical nesting to model complex layouts.

### InventoryStock
The "State" table. It stores the current snapshot of quantities (`on_hand`, `reserved`) for a specific product variant in a specific warehouse. Optimized for fast read operations.

### StockTransaction
The "Event" table. It records every atomic change in inventory. This table is append-only and serves as the source of truth for audit trails and historical analysis.

### StockMovement
Manages the lifecycle of stock transfers between warehouses. It coordinates the `transfer_out` and `transfer_in` transactions required to move goods physically.

### InventorySerial
Tracks individual units of unique products via serial numbers. Manages warranty status and specific location for each tracked item.

### StockCount
Manages the process of physical inventory audits. It records expected vs. counted quantities to identify variances and trigger adjustments.

---

## High-Level Responsibilities of the Database

* Maintain accurate stock levels across multiple warehouses.
* Provide a complete, immutable audit trail of all inventory movements.
* Support hierarchical organization of storage locations.
* Enable tracking of unique items via serial numbers.
* Facilitate inter-warehouse transfers with status tracking.
* Support physical inventory counts and variance approval workflows.

---

## Out of Scope

The following concerns are intentionally excluded from this database design:
* **Order Management:** Customer orders, payments, and shipping logic.
* **Supplier Management:** Vendor master data and procurement workflows.
* **Pricing Strategy:** Product pricing, discounts, and currency conversion.
* **HR Management:** Detailed user profiles beyond simple IDs (e.g., `manager_id`, `created_by`).
