<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\HarvestRecords;

/**
 * HarvestRecordsSearch represents the model behind the search form of `app\models\HarvestRecords`.
 */
class HarvestRecordsSearch extends HarvestRecords
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['harvest_id', 'cycle_id'], 'integer'],
            [['harvest_date', 'staff_id', 'notes'], 'safe'],
            [['quantity_kg', 'market_price'], 'number'],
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
        $query = HarvestRecords::find();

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
            'harvest_id' => $this->harvest_id,
            'cycle_id' => $this->cycle_id,
            'harvest_date' => $this->harvest_date,
            'quantity_kg' => $this->quantity_kg,
            'market_price' => $this->market_price,
        ]);

        $query->andFilterWhere(['like', 'staff_id', $this->staff_id])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
