<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class StockCountSearch extends StockCount
{
    public function rules()
    {
        return [
            [['id', 'warehouse_id', 'counted_by', 'approved_by'], 'integer'],
            [['title', 'status'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = StockCount::find();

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
            'warehouse_id' => $this->warehouse_id,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title]);

        return $dataProvider;
    }
}