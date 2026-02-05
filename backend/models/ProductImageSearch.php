<?php

namespace app\backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ProductImage;

class ProductImageSearch extends ProductImage
{
    public function rules()
    {
        return [[['id', 'product_id', 'variant_id', 'sort_order'], 'integer'], [['image_url', 'alt_text'], 'safe'], [['is_primary', 'is_thumbnail'], 'boolean'],];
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

        $query->andFilterWhere(['product_id' => $this->product_id, 'variant_id' => $this->variant_id, 'is_primary' => $this->is_primary, 'is_thumbnail' => $this->is_thumbnail,]);

        return $dataProvider;
    }
}
