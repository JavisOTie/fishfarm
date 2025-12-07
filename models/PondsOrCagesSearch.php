<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PondsOrCages;

/**
 * PondsOrCagesSearch represents the model behind the search form of `app\models\PondsOrCages`.
 */
class PondsOrCagesSearch extends PondsOrCages
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pond_cage_id', 'unit_id'], 'integer'],
            [['name', 'type', 'created_at', 'status'], 'safe'],
            [['size_m2', 'depth_m'], 'number'],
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
        $query = PondsOrCages::find();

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
            'pond_cage_id' => $this->pond_cage_id,
            'unit_id' => $this->unit_id,
            'size_m2' => $this->size_m2,
            'depth_m' => $this->depth_m,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
