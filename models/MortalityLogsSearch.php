<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\MortalityLogs;

/**
 * MortalityLogsSearch represents the model behind the search form of `app\models\MortalityLogs`.
 */
class MortalityLogsSearch extends MortalityLogs
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['mortality_id', 'cycle_id', 'quantity'], 'integer'],
            [['date', 'cause', 'reported_by', 'notes'], 'safe'],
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
        $query = MortalityLogs::find();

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
            'mortality_id' => $this->mortality_id,
            'cycle_id' => $this->cycle_id,
            'date' => $this->date,
            'quantity' => $this->quantity,
        ]);

        $query->andFilterWhere(['like', 'cause', $this->cause])
            ->andFilterWhere(['like', 'reported_by', $this->reported_by])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
