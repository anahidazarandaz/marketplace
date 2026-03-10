<?php

namespace inventory\controllers;

use inventory\models\Inventory;
use inventory\models\Warehouse;
use inventory\models\Product;
use yii\console\Controller;


class SeedController extends Controller
{
    public function actionIndex()
    {
        $this->seedWarehouses();
        $this->seedProducts();
        $this->seedInventory();

        echo "Seeding completed.\n";
    }

    private function seedWarehouses()
    {
        $warehouses = [
            ['title' => 'Main Warehouse', 'address' => 'Central HQ'],
        ];

        foreach ($warehouses as $w) {
            if (!Warehouse::find()->where(['title' => $w['title']])->exists()) {
                $warehouse = new Warehouse();
                $warehouse->title = $w['title'];
                $warehouse->address = $w['address'];
                $warehouse->created_at = date('Y-m-d H:i:s');
                $warehouse->save(false);

                echo "Seeded warehouse: {$w['title']}\n";
            }
        }
    }

    private function seedProducts()
    {
        $products = [
            ['sku' => 'P100', 'name' => 'Screwdriver'],
            ['sku' => 'P200', 'name' => 'Power Supply'],
            ['sku' => 'P300', 'name' => 'Motherboard'],
            ['sku' => 'P400', 'name' => 'CPU'],
            ['sku' => 'P500', 'name' => 'Graphics Card'],
        ];

        foreach ($products as $p) {
            if (!Product::find()->where(['sku' => $p['sku']])->exists()) {
                $product = new Product();
                $product->sku = $p['sku'];
                $product->name = $p['name'];
                $product->created_at = date('Y-m-d H:i:s');
                $product->save(false);

                echo "Seeded product: {$p['sku']}\n";
            }
        }
    }

    private function seedInventory()
    {
        $inventory = [
            ['sku' => 'P100', 'warehouse' => 'Main Warehouse', 'total_quantity' => 50],
            ['sku' => 'P200', 'warehouse' => 'Main Warehouse', 'total_quantity' => 30],
            ['sku' => 'P300', 'warehouse' => 'Main Warehouse', 'total_quantity' => 20],
            ['sku' => 'P400', 'warehouse' => 'Main Warehouse', 'total_quantity' => 15],
            ['sku' => 'P500', 'warehouse' => 'Main Warehouse', 'total_quantity' => 10],
        ];

        foreach ($inventory as $item) {
            $product = Product::find()->where(['sku' => $item['sku']])->one();
            $warehouse = Warehouse::find()->where(['title' => $item['warehouse']])->one();

            $inv = new Inventory();
            $inv->product_id = $product->id;
            $inv->warehouse_id = $warehouse->id;
            $inv->total_quantity = $item['total_quantity'];
            $inv->updated_at = date('Y-m-d H:i:s');
            $inv->save(false);

            echo "Seeded inventory: {$item['sku']} in {$item['warehouse']} ({$item['total_quantity']})\n";
        }
    }
}