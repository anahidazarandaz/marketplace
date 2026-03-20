# Business Rules and Data Integrity

This document outlines the **core business rules and data integrity constraints** enforced by the Inventory Management System database. The aim is to provide a clear understanding of rules that ensure accuracy in stock levels, proper tracking of movements, and consistency across warehouses and locations.

---

## 1. Warehouse and Location Rules
* **Warehouse Uniqueness**
  `code` _in_ `Warehouse` _is UNIQUE._
  Ensures each warehouse has a distinct identifier for system integration and reporting.
* **Location Hierarchy**
  `parent_id` _references_ `WarehouseLocation.id`_._
  Enables a tree structure for organizing locations (Zone → Aisle → Shelf → Bin).
* **Location Scope**
  A `WarehouseLocation` must belong to a `Warehouse`.
  Ensures locations are strictly contained within a physical warehouse context.
* **Location Type**
  _Allowed values:_ `zone`_,_ `aisle`_,_ `shelf`_,_ `bin`_._
  Defines the granularity of the storage space.

---

## 2. Inventory Stock Rules
* **Stock Uniqueness**
  `warehouse_id` _and_ `variant_id` _in_ `InventoryStock` _form a UNIQUE constraint._
  Ensures there is only one stock record per product variant in each warehouse.
* **Quantity Logic**
  `quantity_on_hand` _represents physical stock, while_ `quantity_reserved` _represents allocated but not yet shipped stock._
  The "Available to Sell" quantity is calculated as `quantity_on_hand - quantity_reserved`.
* **Reorder Point**
  `reorder_level` _triggers low-stock alerts._
  Application logic should monitor this field to generate purchase recommendations.
* **Cost Tracking**
  `last_cost_price` _tracks the most recent acquisition cost._
  Used for inventory valuation and COGS (Cost of Goods Sold) calculations.

---

## 3. Stock Transaction Rules
* **Transaction Types**
  _Allowed values:_ `purchase_in`_,_ `sale_out`_,_ `transfer_in`_,_ `transfer_out`_,_ `adjustment`_,_ `return`_,_ `reserve`_,_ `release`_._
  Categorizes the nature of every stock change.
* **Immutability**
  `StockTransaction` _records are append-only (insert-only)._
  Historical stock levels must never be modified; corrections are made via new `adjustment` transactions.
* **Reference Integrity**
  `reference_type` _and_ `reference_id` _link the transaction to external documents (e.g., Purchase Order, Invoice)._
  Provides auditability and traceability for every stock movement.

---

## 4. Stock Movement (Transfer) Rules
* **Inter-Warehouse Logic**
  `from_warehouse_id` _and_ `to_warehouse_id` _must be different._
  Prevents redundant transfers within the same warehouse.
* **Status Workflow**
  _Allowed values:_ `pending`_,_ `in_transit`_,_ `completed`_,_ `cancelled`_._
  Governs the lifecycle of a stock transfer request.
* **Atomicity**
  A transfer must result in a `transfer_out` transaction in the source warehouse and a `transfer_in` transaction in the destination warehouse upon completion.

---

## 5. Serial Number Rules
* **Global Uniqueness**
  `serial_number` _in_ `InventorySerial` _is UNIQUE._
  Prevents duplication of serial identifiers across the entire system.
* **Lifecycle Status**
  _Allowed values:_ `in_stock`_,_ `sold`_,_ `reserved`_,_ `returned`_,_ `damaged`_._
  Tracks the current state of a uniquely identifiable item.
* **Warranty Tracking**
  `warranty_expiry` _must be a valid date if applicable._
  Enables after-sales support and warranty claim validation.

---

## 6. Stock Count (Audit) Rules
* **Workflow Status**
  _Allowed values:_ `draft`_,_ `ongoing`_,_ `completed`_,_ `approved`_,_ `cancelled`_._
  Ensures stock counts are reviewed and approved before adjusting system inventory.
* **Variance Calculation**
  `variance_qty` _is calculated as_ `counted_qty - expected_qty`_._
  Highlights discrepancies between physical counts and system records.
* **Approval Requirement**
  Inventory adjustments based on stock counts should only be applied when status is `approved`.

---

## 7. Soft Delete Constraints
* **Warehouse and Serial Tracking**
  `Warehouse` _and_ `InventorySerial` _tables use_ `is_deleted`_._
  Ensures historical data is preserved for auditing even after a warehouse is closed or a serial is disposed of.
* **Application Filtering**
  Queries must filter out `is_deleted = true` (or `1`) to prevent inactive data from appearing in operational views.

---

## 8. Summary of Integrity Principles
* **Referential Integrity:** All foreign keys (e.g., `warehouse_id`, `variant_id`) are enforced at the database level.
* **Auditability:** Every stock change is recorded in `StockTransaction` with a timestamp and user reference.
* **Accuracy:** `InventoryStock` acts as the cached aggregate of transactions, while `StockTransaction` is the source of truth.
* **Traceability:** Serial numbers and location mappings allow pinpointing the exact physical location of any item.

These rules collectively ensure that the Inventory Management System database is **accurate, auditable, and reliable** while supporting complex warehouse operations.

