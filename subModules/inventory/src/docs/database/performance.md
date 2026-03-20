# Database Performance Notes

This document outlines the performance considerations, indexing strategies, and expected query patterns for the Inventory Management System.

---

## 1. Indexing Strategy

Indexes are critical for ensuring fast lookups in high-volume transaction tables.

### Core Indexes

| Table                    | Index Name                               | Columns                     | Purpose / Rationale                                                                 |
| ------------------------ | ---------------------------------------- | --------------------------- | ----------------------------------------------------------------------------------- |
| Warehouse                | `uq-warehouse-code`                      | code                        | Ensures unique warehouse codes.                                                     |
| WarehouseLocation        | `idx-warehouse_location-warehouse_id`   | warehouse_id                | Fast retrieval of locations within a warehouse.                                    |
| WarehouseLocation        | `idx-warehouse_location-parent_id`      | parent_id                   | Efficient traversal of the location hierarchy.                                      |
| InventoryStock           | `uq-inventory_stock-warehouse_variant`  | warehouse_id, variant_id    | **Critical.** Enforces uniqueness and fast lookup of stock for a specific variant.  |
| InventoryStock           | `idx-inventory_stock-variant_id`         | variant_id                  | Finding all warehouses that stock a specific variant.                               |
| InventoryLocationMapping | `uq-inv_map-wh-var-loc`                 | warehouse_id, variant_id, location_id | Prevents duplicate mapping entries; fast lookup of bin-specific stock.       |
| StockTransaction         | `idx-stock_transaction-warehouse_id`    | warehouse_id                | Filtering transaction history by warehouse.                                         |
| StockTransaction         | `idx-stock_transaction-variant_id`      | variant_id                  | Filtering transaction history by product.                                          |
| StockTransaction         | `idx-stock_transaction-source_location_id` | source_location_id       | Tracking movements from specific bins.                                             |
| StockTransaction         | `idx-stock_transaction-dest_location_id`   | dest_location_id         | Tracking movements to specific bins.                                               |
| StockMovement            | `idx-stock_movement-from_warehouse_id`  | from_warehouse_id           | Querying outgoing transfers.                                                       |
| StockMovement            | `idx-stock_movement-to_warehouse_id`    | to_warehouse_id             | Querying incoming transfers.                                                       |
| InventorySerial          | `uq-inventory_serial-number`            | serial_number               | **Critical.** Fast validation of serial uniqueness.                                |
| InventorySerial          | `idx-inventory_serial-warehouse_id`     | warehouse_id                | Finding all serials in a warehouse.                                                |
| StockCount               | `idx-stock_count-warehouse_id`          | warehouse_id                | Retrieving audit counts for a warehouse.                                           |
| StockCountItem           | `idx-stock_count_item-stock_count_id`   | stock_count_id              | Retrieving items for a specific count session.                                    |

---

## 2. Expected Query Patterns

1.  **Stock Availability Check**
   *   Query `InventoryStock` where `variant_id = X` and `warehouse_id = Y`.
   *   Calculate `quantity_on_hand - quantity_reserved`.
2.  **Transaction History Lookup**
   *   Select from `StockTransaction` where `variant_id = X` ORDER BY `created_at` DESC.
   *   Used for audit trails and debugging stock discrepancies.
3.  **Bin Picking List**
   *   Join `InventoryLocationMapping` with `WarehouseLocation`.
   *   Filter by `warehouse_id` and `variant_id` to find exact bin locations.
4.  **Serial Validation**
   *   Select from `InventorySerial` where `serial_number = X` and `status = 'in_stock'`.
   *   Used during sales or returns to verify validity.
5.  **Low Stock Report**
   *   Select from `InventoryStock` where `quantity_on_hand <= reorder_level`.

---

## 3. Performance Considerations

*   **Write Concurrency:** The `InventoryStock` table is a hotspot. Frequent updates to the same row (e.g., popular items) can lead to locking. Application logic should use row-level locks or optimistic concurrency control.
*   **Transaction Volume:** `StockTransaction` will grow very large. Consider archiving old transactions (older than X years) to a separate table or data warehouse to maintain write performance.
*   **Soft Delete Overhead:** Queries on `Warehouse` and `InventorySerial` must always include `AND is_deleted = 0`.

---

## 4. Recommendations

*   **Partitioning:** For extremely high-volume systems, consider partitioning `StockTransaction` by `created_at` (e.g., monthly partitions).
*   **Caching:** Cache the results of `InventoryStock` for frequently accessed variants to reduce database load, invalidating the cache immediately upon a transaction.
*   **Monitoring:** Monitor slow queries related to recursive location lookups (if using deep hierarchies).
