<?php

namespace ProductManagement\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use ProductManagement\traits\BaseBehaviorsTrait;
class ProductVariant extends ActiveRecord
{
    use BaseBehaviorsTrait;

    public static function tableName()
    {
        return 'product_variant';
    }

    public function rules()
    {
        return [
            [['product_id', 'sku', 'variant_label', 'status', 'price_reference'], 'required'],
            [['product_id', 'brand_id', 'color_id', 'storage_id', 'ram_id', 'deleted_by'], 'integer'],
            [['price_reference'], 'number'],
            [['is_deleted'], 'boolean'],
            [['variant_label'], 'string', 'max' => 255],
            [['sku'], 'string', 'max' => 191],
            [['sku'], 'unique'],
            [['status'], 'in', 'range' => ['Active', 'Inactive']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'product_id' => 'محصول',
            'sku' => 'کد SKU',
            'variant_label' => 'عنوان variant',
            'status' => 'وضعیت',
            'price_reference' => 'قیمت مرجع',
            'weight' => 'وزن (کیلوگرم)',
            'brand_id' => 'برند',
            'color_id' => 'رنگ',
            'storage_id' => 'حافظه داخلی',
            'ram_id' => 'حافظه رم',
            'is_deleted' => 'حذف شده',
            'deleted_by' => 'حذف توسط',
            'created_at' => 'تاریخ ایجاد',
            'created_by' => 'ایجاد شده توسط',
            'updated_at' => 'تاریخ بروزرسانی',
            'updated_by' => 'بروزرسانی توسط',
            'deleted_at' => 'تاریخ حذف',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['product_id', 'sku', 'variant_label', 'status', 'price_reference', 'brand_id', 'color_id', 'storage_id', 'ram_id'];
        $scenarios['update'] = ['product_id', 'sku', 'variant_label', 'status', 'price_reference', 'brand_id', 'color_id', 'storage_id', 'ram_id'];
        return $scenarios;
    }

    // new record in ProductVariant --cause--> new records in InventoryStock for each active warehouse.
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $warehouses = \Inventory\models\Warehouse::find()->where(['is_active' => true])->all();

            foreach ($warehouses as $warehouse) {
                $stock = new \Inventory\models\InventoryStock();
                $stock->warehouse_id = $warehouse->id;
                $stock->variant_id = $this->id;
                $stock->last_cost_price = $this->price_reference;
                $stock->quantity_on_hand = 0;
                $stock->save();
            }
        }
    }

    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getBrand()
    {
        return $this->hasOne(Brand::class, ['id' => 'brand_id']);
    }

    public function getColor()
    {
        return $this->hasOne(Color::class, ['id' => 'color_id']);
    }

    public function getStorage()
    {
        return $this->hasOne(Storage::class, ['id' => 'storage_id']);
    }

    public function getRam()
    {
        return $this->hasOne(Ram::class, ['id' => 'ram_id']);
    }

    public function getImages()
    {
        return $this->hasMany(ProductImage::class, ['variant_id' => 'id']);
    }

    public function getAttributeValues()
    {
        return $this->hasMany(ProductVariantAttribute::class, ['variant_id' => 'id']);
    }

    public function getPriceHistory()
    {
        return $this->hasMany(ProductVariantPriceHistory::class, ['variant_id' => 'id'])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getDiscountItems()
    {
        return $this->hasMany(DiscountItem::class, ['variant_id' => 'id'])
            ->joinWith('discount')
            ->andWhere(['discount.is_active' => 1]);
    }

    public function getActiveDiscounts()
    {
        return $this->getDiscountItems()
            ->andWhere(['<=', 'discount.starts_at', date('Y-m-d H:i:s')])
            ->andWhere(['>=', 'discount.ends_at', date('Y-m-d H:i:s')]);
    }

    public function getFinalPrice()
    {
        $basePrice = $this->price_reference;
        $bestPrice = $basePrice;

        foreach ($this->activeDiscounts as $item) {
            if ($item->discount->isValidNow()) {
                $newPrice = $item->discount->applyToPrice($basePrice);
                if ($newPrice < $bestPrice) {
                    $bestPrice = $newPrice;
                }
            }
        }

        return $bestPrice;
    }

    public function fields()
    {
        $fields = parent::fields();

        $fields['final_price'] = function() { return $this->getFinalPrice(); };
        $fields['price_history'] = function() { return $this->priceHistory; };
        $fields['active_discounts'] = function() { return $this->activeDiscounts; };

        return $fields;
    }
}
