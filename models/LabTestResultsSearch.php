<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\LabTestResults;

/**
 * LabTestResultsSearch represents the model behind the search form of `app\models\LabTestResults`.
 */
class LabTestResultsSearch extends LabTestResults
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['test_id', 'cycle_id'], 'integer'],
            [['test_date', 'test_type', 'parameter', 'result_value', 'unit', 'notes'], 'safe'],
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
        $query = LabTestResults::find();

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
            'test_id' => $this->test_id,
            'cycle_id' => $this->cycle_id,
            'test_date' => $this->test_date,
        ]);

        $query->andFilterWhere(['like', 'test_type', $this->test_type])
            ->andFilterWhere(['like', 'parameter', $this->parameter])
            ->andFilterWhere(['like', 'result_value', $this->result_value])
            ->andFilterWhere(['like', 'unit', $this->unit])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
