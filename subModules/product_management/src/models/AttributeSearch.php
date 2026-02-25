<?php
namespace ProductManagement\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use ProductManagement\models\Attribute;

class AttributeSearch extends Attribute
{
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['name', 'type', 'display_label'], 'safe'],
            [['is_filterable', 'is_required'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Attribute::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'type' => $this->type,
            'is_filterable' => $this->is_filterable,
            'is_required' => $this->is_required,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'display_label', $this->display_label]);

        return $dataProvider;
    }
}
