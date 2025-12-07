<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FeedInventory;

/**
 * FeedInventorySearch represents the model behind the search form of `app\models\FeedInventory`.
 */
class FeedInventorySearch extends FeedInventory
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['feed_id', 'supplier_id'], 'integer'],
            [['name', 'expiry_date', 'status'], 'safe'],
            [['quantity_kg', 'unit_cost'], 'number'],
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
        $query = FeedInventory::find();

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
            'feed_id' => $this->feed_id,
            'supplier_id' => $this->supplier_id,
            'quantity_kg' => $this->quantity_kg,
            'unit_cost' => $this->unit_cost,
            'expiry_date' => $this->expiry_date,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
