<?php

namespace ProductManagement\models;

use yii\db\ActiveRecord;
use ProductManagement\traits\BaseBehaviorsTrait;
class ProductVariantPriceHistory extends ActiveRecord
{
    use BaseBehaviorsTrait;

    public static function tableName()
    {
        return 'product_variant_price_history';
    }

    public function rules()
    {
        return [
            [['variant_id', 'old_price', 'new_price'], 'required'],
            [['variant_id', 'changed_by'], 'integer'],
            [['old_price', 'new_price'], 'number'],
            [['change_reason'], 'string', 'max' => 255],
            [['created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'variant_id' => 'Variant',
            'old_price' => 'Old Price',
            'new_price' => 'New Price',
            'change_reason' => 'Change Reason',
            'changed_by' => 'Changed By',
            'created_at' => 'Created At',
        ];
    }

    public function getVariant()
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'variant_id']);
    }

    public static function logChange($variantId, $oldPrice, $newPrice, $reason = null)
    {
        if ($oldPrice == $newPrice) {
            return;
        }

        $model = new self();
        $model->variant_id = $variantId;
        $model->old_price = $oldPrice;
        $model->new_price = $newPrice;
        $model->change_reason = $reason;
        $model->changed_by = \Yii::$app->user->id ?? null;
        $model->save(false);
    }

    public static function getLastPrice($variantId)
    {
        return self::find()
            ->where(['variant_id' => $variantId])
            ->orderBy(['created_at' => SORT_DESC])
            ->one();
    }

    public static function getMinPrice($variantId)
    {
        return self::find()
            ->where(['variant_id' => $variantId])
            ->min('new_price');
    }

    public static function getMaxPrice($variantId)
    {
        return self::find()
            ->where(['variant_id' => $variantId])
            ->max('new_price');
    }
}
