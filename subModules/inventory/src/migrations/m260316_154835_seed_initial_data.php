<?php

use yii\db\Migration;

class m260316_154835_seed_initial_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $time = date('Y-m-d H:i:s');

        // Warehouse
        $this->insert('{{%warehouse}}', [
            'title' => 'انبار مرکزی',
            'code' => 'WH-MAIN',
            'address' => 'تهران، خیابان ولیعصر، پلاک ۱',
            'postal_code' => '۱۲۳۴۵۶۷۸۹۰',
            'latitude' => '35.68920000',
            'longitude' => '51.38900000',
            'manager_id' => 1,
            'is_active' => 1,
            'is_deleted' => 0,
        ]);

        $warehouseId = $this->db->getLastInsertID();

        // Warehouse Locations

        // zone
        $this->insert('{{%warehouse_location}}', [
            'warehouse_id' => $warehouseId,
            'parent_id' => null,
            'code' => 'ZONE-A',
            'name' => 'ناحیه A',
            'type' => 'zone',
            'is_active' => 1,
            'created_at' => $time,
        ]);
        $zoneId = $this->db->getLastInsertID();

        // shelf
        $this->insert('{{%warehouse_location}}', [
            'warehouse_id' => $warehouseId,
            'parent_id' => $zoneId,
            'code' => 'SHELF-01',
            'name' => 'قفسه ۱',
            'type' => 'shelf',
            'is_active' => 1,
            'created_at' => $time,
        ]);
        $shelf1Id = $this->db->getLastInsertID();

        $this->insert('{{%warehouse_location}}', [
            'warehouse_id' => $warehouseId,
            'parent_id' => $zoneId,
            'code' => 'SHELF-02',
            'name' => 'قفسه ۲',
            'type' => 'shelf',
            'is_active' => 1,
            'created_at' => $time,
        ]);
        $shelf2Id = $this->db->getLastInsertID();

        // Inventory Stock
        $stocks = [
            // variant_id, quantity_on_hand, quantity_reserved, reorder_level, last_cost_price
            [1, 50, 5, 10, 12000000.0000],
            [2, 30, 2, 10, 13000000.0000],
            [3, 20, 0, 5, 30000000.0000],
            [4, 15, 1, 5, 35000000.0000],
            [5, 100, 10, 20, 8000000.0000],
            [6, 80, 5, 20, 9000000.0000],
        ];

        foreach ($stocks as $stock) {
            $this->insert('{{%inventory_stock}}', [
                'warehouse_id' => $warehouseId,
                'variant_id' => $stock[0],
                'quantity_on_hand' => $stock[1],
                'quantity_reserved' => $stock[2],
                'reorder_level' => $stock[3],
                'last_cost_price' => $stock[4],
                'updated_at' => $time,
            ]);
        }

        // Inventory Location Mapping
        $mappings = [
            // variant_id, location_id, quantity
            [1, $shelf1Id, 30],
            [1, $shelf2Id, 20],
            [2, $shelf1Id, 15],
            [2, $shelf2Id, 15],
            [3, $shelf1Id, 50],
            [4, $shelf2Id, 50],
        ];

        foreach ($mappings as $map) {
            $this->insert('{{%inventory_location_mapping}}', [
                'warehouse_id' => $warehouseId,
                'variant_id' => $map[0],
                'location_id' => $map[1],
                'quantity' => $map[2],
            ]);
        }

        // Stock Transaction
        $this->insert('{{%stock_transaction}}', [
            'warehouse_id' => $warehouseId,
            'variant_id' => 1,
            'quantity' => 50,
            'type' => 'purchase_in',
            'reference_type' => 'PurchaseOrder',
            'reference_id' => 1,
            'unit_cost' => 12000000.0000,
            'description' => 'ثبت موجودی اولیه',
            'created_at' => $time,
            'created_by' => 1,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%stock_transaction}}');
        $this->delete('{{%inventory_location_mapping}}');
        $this->delete('{{%inventory_stock}}');
        $this->delete('{{%warehouse_location}}');
        $this->delete('{{%warehouse}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260316_154835_seed_initial_data cannot be reverted.\n";

        return false;
    }
    */
}

