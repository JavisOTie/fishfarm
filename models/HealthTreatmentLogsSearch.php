<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\HealthTreatmentLogs;

/**
 * HealthTreatmentLogsSearch represents the model behind the search form of `app\models\HealthTreatmentLogs`.
 */
class HealthTreatmentLogsSearch extends HealthTreatmentLogs
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['treatment_id', 'cycle_id'], 'integer'],
            [['date', 'treatment_type', 'medication', 'dosage', 'administered_by', 'notes'], 'safe'],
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
        $query = HealthTreatmentLogs::find();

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
            'treatment_id' => $this->treatment_id,
            'cycle_id' => $this->cycle_id,
            'date' => $this->date,
        ]);

        $query->andFilterWhere(['like', 'treatment_type', $this->treatment_type])
            ->andFilterWhere(['like', 'medication', $this->medication])
            ->andFilterWhere(['like', 'dosage', $this->dosage])
            ->andFilterWhere(['like', 'administered_by', $this->administered_by])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
