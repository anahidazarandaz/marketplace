<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class StockTransactionSearch extends StockTransaction
{
    public $variant_name;
    public $warehouse_title;

    public function rules()
    {
        return [
            [['id', 'warehouse_id', 'variant_id', 'quantity', 'reference_id', 'created_by'], 'integer'],
            [['type', 'reference_type', 'batch_number'], 'safe'],
            [['unit_cost'], 'number'],
            [['description'], 'string'],
            [['variant_name', 'warehouse_title'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = StockTransaction::find();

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
            'variant_id' => $this->variant_id,
            'type' => $this->type,
            'created_by' => $this->created_by,
        ]);

        $query->andFilterWhere(['like', 'reference_type', $this->reference_type])
            ->andFilterWhere(['like', 'batch_number', $this->batch_number]);

        $query->joinWith(['variant', 'warehouse']);
        $query->andFilterWhere(['like', \ProductManagement\models\ProductVariant::tableName() . '.variant_label', $this->variant_name]);
        $query->andFilterWhere(['like', Warehouse::tableName() . '.title', $this->warehouse_title]);

        return $dataProvider;
    }
}