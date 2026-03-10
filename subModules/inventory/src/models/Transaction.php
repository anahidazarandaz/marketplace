<?php

namespace inventory\models;

use yii\db\ActiveRecord;

class Transaction extends ActiveRecord {
    const TYPE_IN = 1;
    const TYPE_OUT = 2;
    const TYPE_RESERVE = 3;
    const TYPE_RELEASE = 4;
    const TYPE_COMMIT  = 5;
    const TYPE_ADJUSTMENT = 6;

    public static function typeLabels()
    {
        return [
            self::TYPE_IN => 'ورود',
            self::TYPE_OUT => 'خروج',
            self::TYPE_RESERVE => 'رزرو',
            self::TYPE_COMMIT => 'فروش',
            self::TYPE_RELEASE => 'لغو',
            self::TYPE_ADJUSTMENT => 'تغیر',
        ];
    }

    public function getTypeLabel()
    {
        $labels = self::typeLabels();
        return $labels[$this->type] ?? 'Unknown';
    }

    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }
    public static function tableName(): string
    {
        return '{{%transaction}}';
    }
    public function fields()
    {
        return
            [
            'id',
            'product_id',
            'product_name' => function () {
                return $this->product->name ?? null;
            },
            'type',
            'quantity',
            'warehouse_id',
            'created_at',
        ];
    }
    public function rules()
    {
        return [
            [['product_id', 'type','quantity', 'warehouse_id'], 'required'],
            [['product_id', 'type', 'quantity', 'warehouse_id', 'created_by'], 'integer'],
            [['created_at'], 'safe'], // NOT integer anymore
        ];
    }
    public static function createTransaction($productId, $type, $quantity, $warehouseId)
    {
        $inventory = Inventory::findOne(['product_id' => $productId, 'warehouse_id' => $warehouseId]);

        $db = \Yii::$app->db;
        $dbTransaction = $db->beginTransaction();

        try {

            $inventory = Inventory::findOne([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId
            ]);


            if (!$inventory) {
            throw new \Exception("Inventory record not found for product $productId in warehouse $warehouseId.");
        }

        $available = $inventory->total_quantity - $inventory->reserved_quantity;

        switch ($type) {
            case self::TYPE_OUT:
                if ($quantity > $available) {
                    throw new \Exception("Not enough available stock to issue. Available: $available");
                }
                $inventory->total_quantity -= $quantity;
                break;
            case self::TYPE_IN:
                $inventory->total_quantity += $quantity;
                break;

            case self::TYPE_RESERVE:
                if ($quantity > $available) {
                    throw new \Exception("Not enough avaliable stock to reserve. Available: $available");
                }
                $inventory->reserved_quantity += $quantity;
                break;

            case self::TYPE_RELEASE:
                if ($quantity > $inventory->reserved_quantity) {
                    throw new \Exception("Can not release more than reserved. Reserved: {$inventory->reserved_quantity}");
                }
                $inventory->reserved_quantity -= $quantity;
                break;

            case self::TYPE_COMMIT:
                if ($quantity > $inventory->reserved_quantity) {
                    throw new \Exception("Cannot commit more than reserved. Reserved: {$inventory->reserved_quantity}");
                }
                $inventory->reserved_quantity -= $quantity;
                $inventory->total_quantity -= $quantity;
                break;

            case self::TYPE_ADJUSTMENT:

                if (($inventory->total_quantity + $quantity) < 0) {
                    throw new \Exception("Adjustment would make negative stock!");
                }
                $inventory->total_quantity += $quantity;

                break;

            default:
                throw new \Exception("Unknown transaction type: $type");
        }

        if (!$inventory->save(false)) {
                throw new \Exception("Failed to update inventory.");
        }

        $txn = new self();
        $txn->product_id = $productId;
        $txn->type = $type;
        $txn->quantity = $quantity;
        $txn->warehouse_id = $warehouseId;
        $txn->created_at = date('Y-m-d H:i:s');

        if (!$txn->save(false)) {
                throw new \Exception("Failed to create transaction record.");
        }
        $dbTransaction->commit();

        return $txn;
    } catch (\Throwable $e) {

            $dbTransaction->rollBack();
            throw $e;
        }

    }
}