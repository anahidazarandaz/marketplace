<?php

namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\Product;

class ProductSearch extends Product
{
    public function rules()
    {
        return [
            [['id', 'category_id', 'created_by', 'updated_by', 'deleted_by'], 'integer'],
            [['name', 'slug', 'status', 'meta_title'], 'safe'],
            [['has_variant'], 'boolean'],
            [['is_deleted'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Product::find()->andWhere(['is_deleted' => false]);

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
            'category_id' => $this->category_id,
            'has_variant' => $this->has_variant,
            'status' => $this->status,
            'is_deleted' => $this->is_deleted,
            'deleted_by' => $this->deleted_by,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'meta_title', $this->meta_title]);

        return $dataProvider;
    }
}
