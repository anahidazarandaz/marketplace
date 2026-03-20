# Database Design Decisions, Trade-offs, and Limitations

This document outlines the key design decisions, trade-offs, and known limitations that guided the database schema for the Inventory Management System.

---

## 1. Aggregated InventoryStock vs. Pure Transactional Model

**Decision:** Maintain an `InventoryStock` table that stores current quantities (`quantity_on_hand`, `quantity_reserved`) alongside the `StockTransaction` history table.

**Rationale:**
* _Read Performance:_ Calculating current stock by summing all historical transactions for every query is computationally expensive and slow.
* _Simplicity:_ Allows quick checks for availability and reorder levels without complex aggregation logic.

**Trade-offs:**
* _Synchronization Risk:_ The `InventoryStock` table must be updated atomically whenever a `StockTransaction` occurs. If the update fails, data inconsistency arises.
* _Complexity:_ Requires application logic (or database triggers) to ensure the aggregate table stays in sync with the transaction log.

**Alternative Considered:** Pure Event Sourcing (calculating stock on the fly). Rejected due to performance concerns for high-frequency inventory checks.

---

## 2. Hierarchical Warehouse Locations

**Decision:** Implement a self-referencing `WarehouseLocation` table with `parent_id` and a `type` enum.

**Rationale:**
* _Flexibility:_ Supports various warehouse layouts (e.g., Zone -> Aisle -> Shelf -> Bin) without hardcoding levels.
* _Granularity:_ Allows tracking stock down to the specific bin level for efficient picking.

**Trade-offs:**
* _Query Complexity:_ Retrieving the full path of a location requires recursive queries (CTEs).
* _Validation Logic:_ Application logic must prevent circular references or invalid depth levels.

---

## 3. Separate StockMovement for Transfers

**Decision:** Use a dedicated `StockMovement` table for inter-warehouse transfers, rather than just relying on `StockTransaction`.

**Rationale:**
* _Lifecycle Management:_ Transfers have a distinct lifecycle (Pending -> In Transit -> Completed) that doesn't fit a single transaction record.
* _Batching:_ Allows grouping multiple items into a single transfer request document.

**Trade-offs:**
* _Redundancy:_ A completed transfer ultimately generates `transfer_out` and `transfer_in` records in `StockTransaction`, meaning the data is represented in two places.
* _Complexity:_ Requires synchronizing the status of `StockMovement` with the resulting transactions.

---

## 4. Inventory Serials as Separate Entity

**Decision:** Store serial numbers in a dedicated `InventorySerial` table linked to `ProductVariant`, rather than a generic attribute.

**Rationale:**
* _Specific Status Tracking:_ Serials have unique lifecycles (warranty, sold, damaged) that generic attributes cannot capture.
* _Performance:_ Enables fast lookups for warranty claims or returns by serial number.

**Trade-offs:**
* _Storage Overhead:_ Every serialized item consumes a full row, increasing database size significantly for high-volume serial tracking.
* _Join Overhead:_ Querying stock for serialized items requires joining this table.

---

## 5. Soft Delete on Warehouse and Serials

**Decision:** Implement soft delete (`is_deleted`) for `Warehouse` and `InventorySerial`.

**Rationale:**
* _Historical Accuracy:_ Transactions referencing a warehouse or serial must remain valid even if the entity is "deleted" (closed/disposed).
* _Recovery:_ Allows restoration of accidentally closed warehouses or records.

**Trade-offs:**
* _Index Bloat:_ Indexes must include the `is_deleted` flag, and queries must always filter it.
* _Uniqueness Constraints:_ Unique constraints (like `serial_number`) must handle soft-deleted records (e.g., allowing a new serial with the same number if the old one is deleted, or enforcing uniqueness across all records).

---

## 6. Location Mapping Granularity

**Decision:** Use `InventoryLocationMapping` to track quantities at specific locations, separate from the aggregate `InventoryStock`.

**Rationale:**
* _Precision:_ Supports bin-level tracking where total warehouse stock might be ۱۰, but they are distributed across ۳ different bins.
* _Picking Efficiency:_ Optimizes pick paths by knowing exactly where items are.

**Trade-offs:**
* _Update Overhead:_ Every stock movement potentially requires updating both the aggregate `InventoryStock` and the specific `InventoryLocationMapping`.
* _Data Volume:_ Significantly increases the number of rows if every unit is tracked individually (though usually tracked in batches).

---

## 7. Known Limitations

* **Multi-Currency Cost:** `last_cost_price` and `purchase_cost` assume a single currency. Multi-currency support is out of scope.
* **Lot/Batch Expiry:** While `batch_number` exists, there is no dedicated table for managing batch expiry dates or FEFO (First Expired, First Out) logic beyond the `warranty_expiry` on serials.
* **Locking Mechanism:** The schema relies on application-level locking to prevent race conditions during stock updates. Database-level row locking (pessimistic locking) is not explicitly defined in the schema but is required for high-concurrency environments.

---

## Summary

This design balances **performance, accuracy, and operational flexibility**. The separation of transaction history from current state, combined with granular location tracking and serial management, provides a robust foundation for warehouse operations, provided that synchronization logic is rigorously implemented.
