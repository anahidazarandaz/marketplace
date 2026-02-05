<?php

namespace app\backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\AttributeValue;

class AttributeValueSearch extends AttributeValue
{
    public function rules()
    {
        return [[['id', 'attribute_id'], 'integer'], [['value_text'], 'safe'], [['value_numeric'], 'number'],];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = AttributeValue::find();

        $dataProvider = new ActiveDataProvider(['query' => $query]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['attribute_id' => $this->attribute_id, 'value_numeric' => $this->value_numeric,]);

        $query->andFilterWhere(['like', 'value_text', $this->value_text]);

        return $dataProvider;
    }
}
