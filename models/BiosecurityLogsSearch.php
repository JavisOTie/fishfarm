<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\BiosecurityLogs;

/**
 * BiosecurityLogsSearch represents the model behind the search form of `app\models\BiosecurityLogs`.
 */
class BiosecurityLogsSearch extends BiosecurityLogs
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['biosecurity_id', 'farm_id'], 'integer'],
            [['date', 'check_type', 'performed_by', 'result', 'notes'], 'safe'],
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
        $query = BiosecurityLogs::find();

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
            'biosecurity_id' => $this->biosecurity_id,
            'farm_id' => $this->farm_id,
            'date' => $this->date,
        ]);

        $query->andFilterWhere(['like', 'check_type', $this->check_type])
            ->andFilterWhere(['like', 'performed_by', $this->performed_by])
            ->andFilterWhere(['like', 'result', $this->result])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
