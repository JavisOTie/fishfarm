<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\WaterQualityLogs;

/**
 * WaterQualityLogsSearch represents the model behind the search form of `app\models\WaterQualityLogs`.
 */
class WaterQualityLogsSearch extends WaterQualityLogs
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['water_quality_id', 'pond_cage_id'], 'integer'],
            [['date', 'notes'], 'safe'],
            [['temperature_c', 'ph', 'dissolved_oxygen_mg'], 'number'],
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
        $query = WaterQualityLogs::find();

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
            'water_quality_id' => $this->water_quality_id,
            'pond_cage_id' => $this->pond_cage_id,
            'date' => $this->date,
            'temperature_c' => $this->temperature_c,
            'ph' => $this->ph,
            'dissolved_oxygen_mg' => $this->dissolved_oxygen_mg,
        ]);

        $query->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
