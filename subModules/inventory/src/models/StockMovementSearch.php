<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class StockMovementSearch extends StockMovement
{
    public function rules()
    {
        return [
            [['id', 'from_warehouse_id', 'to_warehouse_id', 'variant_id', 'quantity', 'requested_by', 'completed_by', 'created_by'], 'integer'],
            [['status', 'notes'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = StockMovement::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'from_warehouse_id' => $this->from_warehouse_id,
            'to_warehouse_id' => $this->to_warehouse_id,
            'variant_id' => $this->variant_id,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}