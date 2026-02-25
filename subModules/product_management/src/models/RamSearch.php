<?php

namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\Ram;

class RamSearch extends Ram
{
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['value'], 'safe'],
            [['is_active'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Ram::find();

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
            'is_active' => $this->is_active,
        ]);

        $query->andFilterWhere(['like', 'value', $this->value]);


        return $dataProvider;
    }
}
