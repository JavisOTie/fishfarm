<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Species;

/**
 * SpeciesSearch represents the model behind the search form of `app\models\Species`.
 */
class SpeciesSearch extends Species
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['species_id'], 'integer'],
            [['name', 'common_name', 'description', 'created_at'], 'safe'],
            [['optimal_temp', 'optimal_ph'], 'number'],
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
        $query = Species::find();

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
            'species_id' => $this->species_id,
            'optimal_temp' => $this->optimal_temp,
            'optimal_ph' => $this->optimal_ph,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'common_name', $this->common_name])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
