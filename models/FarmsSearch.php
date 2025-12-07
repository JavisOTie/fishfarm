<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Farms;

/**
 * FarmsSearch represents the model behind the search form of `app\models\Farms`.
 */
class FarmsSearch extends Farms
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id'], 'integer'],
            [['farm_name', 'location', 'owner_id', 'created_at', 'status'], 'safe'],
            [['size_hectares'], 'number'],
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
        $query = Farms::find();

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
            'farm_id' => $this->farm_id,
            'size_hectares' => $this->size_hectares,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'farm_name', $this->farm_name])
            ->andFilterWhere(['like', 'location', $this->location])
            ->andFilterWhere(['like', 'owner_id', $this->owner_id])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
