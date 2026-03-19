<?php
namespace Inventory\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class InventorySerialSearch extends InventorySerial
{
    public function rules()
    {
        return [
            [['id', 'warehouse_id', 'variant_id', 'sale_reference_id', 'location_id'], 'integer'],
            [['serial_number', 'status'], 'safe'],
            [['purchase_cost'], 'number'],
            [['is_deleted'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = InventorySerial::find()->where(['is_deleted' => false]);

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
            'warehouse_id' => $this->warehouse_id,
            'variant_id' => $this->variant_id,
            'status' => $this->status,
            'is_deleted' => $this->is_deleted,
        ]);

        $query->andFilterWhere(['like', 'serial_number', $this->serial_number]);

        return $dataProvider;
    }
}