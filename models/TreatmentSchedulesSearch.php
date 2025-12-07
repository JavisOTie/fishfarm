<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TreatmentSchedules;

/**
 * TreatmentSchedulesSearch represents the model behind the search form of `app\models\TreatmentSchedules`.
 */
class TreatmentSchedulesSearch extends TreatmentSchedules
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['schedule_id', 'cycle_id', 'frequency_days'], 'integer'],
            [['treatment_type', 'scheduled_date', 'medication', 'status'], 'safe'],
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
        $query = TreatmentSchedules::find();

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
            'schedule_id' => $this->schedule_id,
            'cycle_id' => $this->cycle_id,
            'scheduled_date' => $this->scheduled_date,
            'frequency_days' => $this->frequency_days,
        ]);

        $query->andFilterWhere(['like', 'treatment_type', $this->treatment_type])
            ->andFilterWhere(['like', 'medication', $this->medication])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
