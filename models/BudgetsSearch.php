<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Budgets;

/**
 * BudgetsSearch represents the model behind the search form of `app\models\Budgets`.
 */
class BudgetsSearch extends Budgets
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['budget_id', 'farm_id'], 'integer'],
            [['budget_year', 'category', 'status'], 'safe'],
            [['allocated_amount', 'spent_amount'], 'number'],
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
        $query = Budgets::find();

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
            'budget_id' => $this->budget_id,
            'farm_id' => $this->farm_id,
            'budget_year' => $this->budget_year,
            'allocated_amount' => $this->allocated_amount,
            'spent_amount' => $this->spent_amount,
        ]);

        $query->andFilterWhere(['like', 'category', $this->category])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
