<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FarmRiskAssessments;

/**
 * FarmRiskAssessmentsSearch represents the model behind the search form of `app\models\FarmRiskAssessments`.
 */
class FarmRiskAssessmentsSearch extends FarmRiskAssessments
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['assessment_id', 'farm_id'], 'integer'],
            [['assessment_date', 'risk_level', 'risk_type', 'description', 'mitigation_plan', 'status'], 'safe'],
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
        $query = FarmRiskAssessments::find();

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
            'assessment_id' => $this->assessment_id,
            'farm_id' => $this->farm_id,
            'assessment_date' => $this->assessment_date,
        ]);

        $query->andFilterWhere(['like', 'risk_level', $this->risk_level])
            ->andFilterWhere(['like', 'risk_type', $this->risk_type])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'mitigation_plan', $this->mitigation_plan])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
