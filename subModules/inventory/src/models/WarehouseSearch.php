<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class WarehouseSearch extends Warehouse
{
    public function rules()
    {
        return [
            [['id', 'manager_id', 'deleted_by'], 'integer'],
            [['title', 'code', 'address', 'postal_code'], 'safe'],
            [['is_active', 'is_deleted'], 'boolean'],
            [['latitude', 'longitude'], 'number'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Warehouse::find()->andWhere(['is_deleted' => false]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
//            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'manager_id' => $this->manager_id,
            'is_active' => $this->is_active,
            'is_deleted' => $this->is_deleted,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'code', $this->code])
            ->andFilterWhere(['like', 'address', $this->address]);

        return $dataProvider;
    }
}