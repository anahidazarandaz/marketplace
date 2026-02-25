<?php

namespace ProductManagement\models;

use yii\db\ActiveRecord;
use ProductManagement\traits\BaseBehaviorsTrait;
class Discount extends ActiveRecord
{
    use BaseBehaviorsTrait;

    const TYPE_PERCENTAGE = 'percentage';
    const TYPE_FIXED = 'fixed';

    public static function tableName()
    {
        return 'discount';
    }

    public function rules()
    {
        return [
            [['title', 'type', 'value'], 'required'],
            [['value'], 'number'],
            [['priority'], 'integer'],
            [['is_active'], 'boolean'],
            [['starts_at', 'ends_at', 'created_at', 'updated_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
            [['type'], 'in', 'range' => [self::TYPE_PERCENTAGE, self::TYPE_FIXED]],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'type' => 'Type',
            'value' => 'Value',
            'starts_at' => 'Starts At',
            'ends_at' => 'Ends At',
            'is_active' => 'Is Active',
            'priority' => 'Priority',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    public function getItems()
    {
        return $this->hasMany(DiscountItem::class, ['discount_id' => 'id']);
    }

    public function isValidNow()
    {
        $now = date('Y-m-d H:i:s');

        return $this->is_active &&
            (!$this->starts_at || $this->starts_at <= $now) &&
            (!$this->ends_at || $this->ends_at >= $now);
    }

    public function applyToPrice($price)
    {
        if (!$this->isValidNow()) {
            return $price;
        }

        if ($this->type == self::TYPE_PERCENTAGE) {
            return $price - ($price * $this->value / 100);
        }

        if ($this->type == self::TYPE_FIXED) {
            return max(0, $price - $this->value);
        }

        return $price;
    }

    public static function getActiveDiscounts()
    {
        $now = date('Y-m-d H:i:s');

        return self::find()
            ->where(['is_active' => 1])
            ->andWhere(['<=', 'starts_at', $now])
            ->andWhere(['>=', 'ends_at', $now])
            ->orderBy(['priority' => SORT_DESC])
            ->all();
    }
}
