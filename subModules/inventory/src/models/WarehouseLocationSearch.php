<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class WarehouseLocationSearch extends WarehouseLocation
{
    public function rules()
    {
        return [
            [['id', 'warehouse_id', 'parent_id'], 'integer'],
            [['code', 'name', 'type'], 'safe'],
            [['is_active'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $warehouse_id = null)
    {
        $query = WarehouseLocation::find();

        //just show the locations of that warehouse
        if ($warehouse_id !== null) {
            $query->andWhere(['warehouse_id' => $warehouse_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_ASC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'parent_id' => $this->parent_id,
            'type' => $this->type,
            'is_active' => $this->is_active,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'code', $this->code]);

        return $dataProvider;
    }
}