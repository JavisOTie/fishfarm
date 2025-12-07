<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\AnalyticsReports;

/**
 * AnalyticsReportsSearch represents the model behind the search form of `app\models\AnalyticsReports`.
 */
class AnalyticsReportsSearch extends AnalyticsReports
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['report_id'], 'integer'],
            [['report_name', 'report_type', 'generated_date', 'period_start', 'period_end', 'file_path', 'generated_by'], 'safe'],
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
        $query = AnalyticsReports::find();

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
            'report_id' => $this->report_id,
            'generated_date' => $this->generated_date,
            'period_start' => $this->period_start,
            'period_end' => $this->period_end,
        ]);

        $query->andFilterWhere(['like', 'report_name', $this->report_name])
            ->andFilterWhere(['like', 'report_type', $this->report_type])
            ->andFilterWhere(['like', 'file_path', $this->file_path])
            ->andFilterWhere(['like', 'generated_by', $this->generated_by]);

        return $dataProvider;
    }
}
