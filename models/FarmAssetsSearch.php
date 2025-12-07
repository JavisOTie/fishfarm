<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FarmAssets;

/**
 * FarmAssetsSearch represents the model behind the search form of `app\models\FarmAssets`.
 */
class FarmAssetsSearch extends FarmAssets
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['asset_id', 'farm_id'], 'integer'],
            [['name', 'asset_type', 'purchase_date', 'condition', 'status'], 'safe'],
            [['value'], 'number'],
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
        $query = FarmAssets::find();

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
            'asset_id' => $this->asset_id,
            'farm_id' => $this->farm_id,
            'purchase_date' => $this->purchase_date,
            'value' => $this->value,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'asset_type', $this->asset_type])
            ->andFilterWhere(['like', 'condition', $this->condition])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
