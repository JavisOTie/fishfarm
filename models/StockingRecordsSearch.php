<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\StockingRecords;

/**
 * StockingRecordsSearch represents the model behind the search form of `app\models\StockingRecords`.
 */
class StockingRecordsSearch extends StockingRecords
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stocking_id', 'cycle_id', 'species_id', 'quantity'], 'integer'],
            [['date_stocked', 'source'], 'safe'],
            [['cost'], 'number'],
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
        $query = StockingRecords::find();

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
            'stocking_id' => $this->stocking_id,
            'cycle_id' => $this->cycle_id,
            'date_stocked' => $this->date_stocked,
            'species_id' => $this->species_id,
            'quantity' => $this->quantity,
            'cost' => $this->cost,
        ]);

        $query->andFilterWhere(['like', 'source', $this->source]);

        return $dataProvider;
    }
}
