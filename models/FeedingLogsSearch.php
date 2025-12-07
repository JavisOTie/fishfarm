<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FeedingLogs;

/**
 * FeedingLogsSearch represents the model behind the search form of `app\models\FeedingLogs`.
 */
class FeedingLogsSearch extends FeedingLogs
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['feeding_id', 'cycle_id'], 'integer'],
            [['date', 'feed_type', 'staff_id', 'notes'], 'safe'],
            [['quantity_kg'], 'number'],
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
        $query = FeedingLogs::find();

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
            'feeding_id' => $this->feeding_id,
            'cycle_id' => $this->cycle_id,
            'date' => $this->date,
            'quantity_kg' => $this->quantity_kg,
        ]);

        $query->andFilterWhere(['like', 'feed_type', $this->feed_type])
            ->andFilterWhere(['like', 'staff_id', $this->staff_id])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
