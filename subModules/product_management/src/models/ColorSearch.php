<?php

namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\Color;

class ColorSearch extends Color
{
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['name', 'hex_code'], 'safe'],
            [['is_active'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Color::find();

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

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'hex_code', $this->hex_code]);

        return $dataProvider;
    }
}
