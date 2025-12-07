<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PondCycles;

/**
 * PondCyclesSearch represents the model behind the search form of `app\models\PondCycles`.
 */
class PondCyclesSearch extends PondCycles
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'pond_cage_id', 'species_id', 'initial_stock', 'current_stock'], 'integer'],
            [['start_date', 'end_date', 'status'], 'safe'],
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
        $query = PondCycles::find();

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
            'cycle_id' => $this->cycle_id,
            'pond_cage_id' => $this->pond_cage_id,
            'species_id' => $this->species_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'initial_stock' => $this->initial_stock,
            'current_stock' => $this->current_stock,
        ]);

        $query->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
