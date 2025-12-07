<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProductionForecasts;

/**
 * ProductionForecastsSearch represents the model behind the search form of `app\models\ProductionForecasts`.
 */
class ProductionForecastsSearch extends ProductionForecasts
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['forecast_id', 'farm_id', 'species_id'], 'integer'],
            [['forecast_date', 'notes'], 'safe'],
            [['predicted_yield', 'confidence_level'], 'number'],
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
        $query = ProductionForecasts::find();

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
            'forecast_id' => $this->forecast_id,
            'farm_id' => $this->farm_id,
            'species_id' => $this->species_id,
            'forecast_date' => $this->forecast_date,
            'predicted_yield' => $this->predicted_yield,
            'confidence_level' => $this->confidence_level,
        ]);

        $query->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
