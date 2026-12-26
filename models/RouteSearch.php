<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class RouteSearch extends Route
{
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['name', 'difficulty'], 'safe'],
            [['distance', 'duration'], 'number'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Route::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'distance' => $this->distance,
            'duration' => $this->duration,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
              ->andFilterWhere(['like', 'difficulty', $this->difficulty]);

        return $dataProvider;
    }
}