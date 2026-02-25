<?php

namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\ProductImage;

class ProductImageSearch extends ProductImage
{
    public function rules()
    {
        return [
            [['id', 'product_id', 'variant_id', 'sort_order', 'deleted_by'], 'integer'],
            [['image_url', 'alt_text'], 'safe'],
            [['is_primary', 'is_thumbnail', 'is_deleted'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ProductImage::find()->andWhere(['is_deleted' => false]);

        $dataProvider = new ActiveDataProvider(['query' => $query]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'product_id' => $this->product_id,
            'variant_id' => $this->variant_id,
            'sort_order' => $this->sort_order,
            'is_primary' => $this->is_primary,
            'is_thumbnail' => $this->is_thumbnail,
            'deleted_by' => $this->deleted_by,
        ]);

        $query->andFilterWhere(['like', 'image_url', $this->image_url])
            ->andFilterWhere(['like', 'alt_text', $this->alt_text]);

        return $dataProvider;
    }
}
