<?php

namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\Brand;

class BrandSearch extends Brand
{
    public function rules()
    {
        return [
            [['id', 'deleted_by'], 'integer'],
            [['name', 'slug', 'description'], 'safe'],
            [['is_active', 'is_deleted'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Brand::find()->andWhere(['is_deleted' => false]);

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
            'is_deleted' => $this->is_deleted,
            'deleted_by' => $this->deleted_by,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
