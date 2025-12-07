<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\HealthIncidents;

/**
 * HealthIncidentsSearch represents the model behind the search form of `app\models\HealthIncidents`.
 */
class HealthIncidentsSearch extends HealthIncidents
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['incident_id', 'cycle_id'], 'integer'],
            [['date', 'incident_type', 'description', 'staff_id', 'resolution'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = HealthIncidents::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'incident_id' => $this->incident_id,
            'cycle_id' => $this->cycle_id,
            'date' => $this->date,
        ]);

        $query->andFilterWhere(['like', 'incident_type', $this->incident_type])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'staff_id', $this->staff_id])
            ->andFilterWhere(['like', 'resolution', $this->resolution]);

        return $dataProvider;
    }
}
