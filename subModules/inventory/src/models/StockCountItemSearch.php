<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class StockCountItemSearch extends StockCountItem
{
    public $variant_label;
    public $location_name;

    public function rules()
    {
        return [
            [['id', 'variant_id', 'location_id', 'stock_count_id'], 'integer'],
            [['expected_qty', 'counted_qty', 'variance_qty', 'cost_price'], 'number'],
            [['reason', 'created_at'], 'safe'],
            [['variant_label', 'location_name'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = StockCountItem::find();

        $query->joinWith(['variant']);
        $query->joinWith(['warehouseLocation']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'stock_count_item.variant_id' => $this->variant_id,
            'stock_count_item.location_id' => $this->location_id,
            'stock_count_item.stock_count_id' => $this->stock_count_id,
            'expected_qty' => $this->expected_qty,
            'counted_qty' => $this->counted_qty,
            'variance_qty' => $this->variance_qty,
            'cost_price' => $this->cost_price,
        ]);

        $query->andFilterWhere(['like', 'reason', $this->reason]);
        $query->andFilterWhere(['like', 'created_at', $this->created_at]);

        // join with other tables
        $query->andFilterWhere(['like', \ProductManagement\models\ProductVariant::tableName() . '.variant_label', $this->variant_label]);
        $query->andFilterWhere(['like', WarehouseLocation::tableName() . '.name', $this->location_name]);

        return $dataProvider;
    }
}