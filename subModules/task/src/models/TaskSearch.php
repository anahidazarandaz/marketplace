<?php

namespace hesabro\task\models;

use yii\data\ActiveDataProvider;
use hesabro\task\models\Tasks;

class TaskSearch extends Tasks
{
    public $due_date_str;  // اضافه شد: برای نگهداری رشته تاریخ

    public function rules()
    {
        return [
            [['title', 'done', 'created_by', 'due_date_str'], 'safe'],
            [['created_by'], 'integer'],
        ];
    }

    public function search($params, $user_id)
    {
        $query = Tasks::find()->where([
            'assignee_id' => (int)$user_id,
            'status' => Tasks::STATUS_ASSIGABLE
        ]);

        $dataProvider = new ActiveDataProvider(['query' => $query]);
        $this->load($params);

         $dueTimestamp = null;
        if ($this->due_date_str) {
            $dueTimestamp = strtotime($this->due_date_str);
        }

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($this->done) {
            $query->andWhere(['not', ['done' => null]]);
        }

        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['created_by' => $this->created_by]);


        if ($dueTimestamp !== null) {
            $query->andWhere(['>', 'due_date', $dueTimestamp]);
        }

        return $dataProvider;
    }
}