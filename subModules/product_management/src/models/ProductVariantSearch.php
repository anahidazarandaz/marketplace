<?php

namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\ProductVariant;

class ProductVariantSearch extends ProductVariant
{
    public function rules()
    {
        return [
            [['id', 'product_id', 'brand_id', 'color_id', 'storage_id', 'ram_id', 'created_by', 'updated_by', 'deleted_by'], 'integer'],
            [['sku', 'variant_label', 'status'], 'safe'],
            [['price_reference'], 'number'],
            [['is_deleted'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ProductVariant::find()->andWhere(['is_deleted' => false]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'product_id' => $this->product_id,
            'brand_id' => $this->brand_id,
            'color_id' => $this->color_id,
            'storage_id' => $this->storage_id,
            'ram_id' => $this->ram_id,
            'status' => $this->status,
            'price_reference' => $this->price_reference,
            'is_deleted' => $this->is_deleted,
            'deleted_by' => $this->deleted_by,
        ]);

        $query->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['like', 'variant_label', $this->variant_label]);

        return $dataProvider;
    }
}
