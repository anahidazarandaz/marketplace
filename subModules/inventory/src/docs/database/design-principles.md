# Design Principles & Assumptions

This document outlines the core design principles, architectural decisions, and underlying assumptions that guided the Inventory Management System database schema design.

---

## 1. Immutable Transaction Log

**Principle:** Stock changes are recorded as immutable events in `StockTransaction`.

**Rationale:**
* _Audit Trail:_ Provides a complete, unalterable history of inventory movement.
* _Reproducibility:_ Allows reconstruction of stock state at any point in time.

**Assumption:**
* Current stock levels in `InventoryStock` are derived from the sum of these transactions but are cached for performance.

---

## 2. Warehouse-Centric Inventory

**Principle:** Inventory is primarily tracked and aggregated at the `Warehouse` level.

**Rationale:**
* _Operational Boundaries:_ Warehouses act as distinct logical and physical containers for stock.
* _Performance:_ Simplifies high-level reporting and allocation logic.

**Assumption:**
* While `WarehouseLocation` provides detail, the "truth" of availability for an order is usually determined at the warehouse level first.

---

## 3. Location Hierarchy Flexibility

**Principle:** Storage locations are modeled as a flexible hierarchy (Zone → Aisle → Shelf → Bin).

**Rationale:**
* _Adaptability:_ Different warehouses have different layouts; a rigid structure would not fit all use cases.
* _Scalability:_ Allows deep nesting for complex fulfillment centers.

**Assumption:**
* The application layer is responsible for enforcing the logical depth (e.g., preventing a Bin from containing a Zone).

---

## 4. Reservation Logic

**Principle:** Stock is split into `quantity_on_hand` and `quantity_reserved`.

**Rationale:**
* _Overselling Prevention:_ Ensures stock promised to customers (orders) is not sold to others.
* _Visibility:_ Distinguishes between what is physically present and what is actually available to promise (ATP).

**Assumption:**
* `quantity_reserved` is decremented when an order is shipped or cancelled.

---

## 5. Serial Number Lifecycle Management

**Principle:** High-value or unique items are tracked individually via `InventorySerial`.

**Rationale:**
* _Warranty & Service:_ Essential for industries requiring warranty tracking (electronics, automotive).
* _Fraud Prevention:_ Prevents theft and resale of stolen goods by tracking unique IDs.

**Assumption:**
* Not all `ProductVariants` are serialized. The application determines which variants require serial tracking.

---

## 6. Transfer as a Process

**Principle:** Moving stock between warehouses is modeled as a process (`StockMovement`) with a state machine, rather than a single atomic update.

**Rationale:**
* _Transit Time:_ Acknowledges the physical time it takes for goods to move between locations.
* _Approval Workflow:_ Allows managers to approve transfer requests before stock is physically moved.

**Assumption:**
* Stock is "removed" from the source's available count when status changes to `in_transit`.

---

## 7. Stock Count as an Audit Event

**Principle:** Physical inventory counts are managed via `StockCount` and `StockCountItem`.

**Rationale:**
* _Discrepancy Management:_ Explicitly records differences between expected and actual counts.
* _Approval Control:_ Prevents unauthorized adjustments to inventory values.

**Assumption:**
* Adjustments are only posted to `InventoryStock` after a count is marked `approved`.

---

## 8. Soft Delete for Reference Integrity

**Principle:** Warehouses and Serials use soft deletes to preserve referential integrity in historical transactions.

**Rationale:**
* _Historical Reports:_ Reports generated in the future should still show the name of the warehouse where a transaction occurred, even if that warehouse is now closed.

**Assumption:**
* Active queries will filter out `is_deleted` records to prevent selection in UI dropdowns.

---

## Summary

The database design prioritizes **data integrity, auditability, and operational realism**. By separating the transaction log from the current state and modeling complex operations like transfers and counts as distinct workflows, the system supports robust warehouse management capabilities.
