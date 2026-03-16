<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class InventoryStockSearch extends InventoryStock
{
    public $variant_name;

    public function rules()
    {
        return [
            [['id', 'warehouse_id', 'variant_id'], 'integer'],
            [['quantity_on_hand', 'quantity_reserved', 'reorder_level', 'max_stock'], 'integer'],
            [['last_cost_price'], 'number'],
            [['variant_name'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = InventoryStock::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'variant_id' => $this->variant_id,
        ]);

        //search with variant name
        $query->joinWith(['variant']);
        $query->andFilterWhere(['like', \ProductManagement\models\ProductVariant::tableName() . '.variant_label', $this->variant_name]);

        return $dataProvider;
    }
}