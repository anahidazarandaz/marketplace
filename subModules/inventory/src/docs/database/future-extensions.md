# Future Extensions and Known Limitations

This document outlines **potential future extensions and intentionally unhandled areas** of the Inventory Management System database.

---

## 1. Bin Management and Put-Away Logic

**Potential Extension:**
* Introduction of logic to suggest optimal `WarehouseLocation` (Bin) for receiving goods based on product dimensions, velocity, or compatibility rules.
* Table: `BinConstraint` to define rules (e.g., "Cannot put flammable items in Zone A").

**Rationale:**
* Improves warehouse efficiency and space utilization.
* Reduces picker travel time.

---

## 2. Advanced Lot and Batch Tracking

**Potential Extension:**
* Dedicated `Batch` table to track expiry dates, manufacturing dates, and supplier information for groups of items.
* Support for FEFO (First Expired, First Out) picking strategies.

**Rationale:**
* Critical for perishable goods or pharmaceuticals.
* Currently, only `batch_number` (string) exists in transactions, which lacks validation and logic.

---

## 3. Multi-Warehouse Allocation Algorithms

**Potential Extension:**
* Stored procedures or application services to automatically determine the best warehouse to fulfill an order from based on proximity, stock levels, and shipping costs.

**Rationale:**
* Optimizes fulfillment logic in distributed warehouse networks.

---

## 4. Kit Assembly and Disassembly

**Potential Extension:**
* Support for "Bundles" or "Kits" where multiple variants are combined into a single sellable unit, requiring automatic stock deduction of components when the kit is sold.

**Rationale:**
* Common in retail and manufacturing.

---

## 5. Known Limitations (Intentionally Out of Scope)

* **Pricing and Discounts:** The schema tracks `last_cost_price` but does not handle selling prices, markdowns, or promotional discounts.
* **Supplier Management:** While `purchase_in` transactions exist, there is no `Supplier` master table to define vendor details, lead times, or contracts.
* **Order Management:** The schema records `sale_out` but does not store Order details (customer ID, shipping address, payment status). It assumes an external Order System references these transactions.
* **Currency:** All monetary fields assume a single base currency.

---

## Summary

The current schema provides a solid foundation for **inventory tracking, warehousing, and auditing**. Future extensions such as **advanced batch tracking, automated put-away, and kitting** can be integrated without disrupting the core transactional integrity of the system.
