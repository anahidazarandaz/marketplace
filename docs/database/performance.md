# Database Performance Notes

This document outlines the performance considerations, indexing strategies, and expected query patterns for the Product Management System database. The goal is to provide a **clear rationale for indexing decisions and optimization strategies** while maintaining data integrity and scalability.

---

## 1. Indexing Strategy

Indexes are applied selectively based on the most common read patterns, including filtering, searching, and join operations.

### Core Indexes

| Table                   | Index Name             | Columns            | Purpose / Rationale                                                |
| ----------------------- | ---------------------- | ------------------ | ------------------------------------------------------------------ |
| Category                | idx_parent_id          | parent_id          | Efficient retrieval of child categories and hierarchical traversal |
| Category                | idx_is_deleted         | is_deleted         | Quick filtering of active categories (soft delete)                 |
| Product                 | idx_category_id        | category_id        | Fast filtering of products by category                             |
| Product                 | idx_is_deleted         | is_deleted         | Soft delete filtering for active products                          |
| ProductVariant          | idx_product_id         | product_id         | Join with Product for variant retrieval                            |
| ProductVariant          | idx_brand_id           | brand_id           | Filtering variants by brand                                        |
| ProductVariant          | idx_color_id           | color_id           | Filtering variants by color                                        |
| ProductVariant          | idx_storage_id         | storage_id         | Filtering variants by storage                                      |
| ProductVariant          | idx_ram_id             | ram_id             | Filtering variants by RAM                                          |
| ProductVariant          | idx_is_deleted         | is_deleted         | Soft delete filtering for variants                                 |
| ProductImage            | idx_product_id         | product_id         | Retrieve images associated with products quickly                   |
| ProductImage            | idx_variant_id         | variant_id         | Retrieve images associated with variants quickly                   |
| ProductImage            | idx_is_deleted         | is_deleted         | Soft delete filtering                                              |
| AttributeValue          | idx_attribute_id       | attribute_id       | Join operations for attribute filtering                            |
| ProductVariantAttribute | idx_variant_id         | variant_id         | Join with ProductVariant                                           |
| ProductVariantAttribute | idx_attribute_value_id | attribute_value_id | Join with AttributeValue                                           |

### Rationale for Indexes

* Foreign key indexes improve join performance.
* `is_deleted` indexes optimize queries that filter out soft-deleted records.
* Attribute-related indexes enable fast filtering for dynamic product specifications.
* Indexes on common lookup tables (Brand, Color, Storage, RAM) reduce query latency.

---

## 2. Expected Query Patterns

1. **Category-based Product Listing**

    * Filter products by `category_id` and `is_deleted=false`.
    * Join with ProductVariant for SKU-level details.

2. **Variant Filtering**

    * Retrieve variants by brand, color, storage, or RAM.
    * Join with AttributeValue and ProductVariantAttribute for dynamic attribute filters.

3. **Search and SEO**

    * Queries using `slug`, `meta_title`, `meta_description` for frontend display.
    * Efficient retrieval without unnecessary joins.

4. **Soft Delete Filtering**

    * All entity queries include `is_deleted=false` to exclude soft-deleted records.

5. **Image Retrieval**

    * Fetch all images associated with a Product or ProductVariant using foreign key indexes.

---

## 3. Performance Considerations

* **Read-heavy workload**: The system is optimized for catalog browsing, faceted filtering, and product variant retrieval.
* **Controlled denormalization**: Fields such as `Category.level` and `Product.has_variant` reduce join complexity in frequent queries.
* **Monitoring**: Index usage should be monitored in production to adapt to evolving query patterns.
* **Trade-offs**: Additional indexes increase storage and slightly impact write performance.

---

## 4. Recommendations

* Periodically review slow queries and adjust indexes.
* Consider caching frequently accessed query results for high-traffic endpoints.
* Ensure that application-level filters (especially soft delete) are consistently applied to avoid stale or deleted data exposure.

---

**Summary:**
The indexing and query strategies are designed to balance **read performance, flexibility, and maintainability**, ensuring the Product Management System scales efficiently while supporting dynamic product specifications and catalog browsing.
