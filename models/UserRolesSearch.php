<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\UserRoles;

/**
 * UserRolesSearch represents the model behind the search form of `app\models\UserRoles`.
 */
class UserRolesSearch extends UserRoles
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_role_id', 'user_id', 'role_id', 'assigned_by', 'assigned_at', 'expires_at', 'status'], 'safe'],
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
        $query = UserRoles::find();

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
            'assigned_at' => $this->assigned_at,
            'expires_at' => $this->expires_at,
        ]);

        $query->andFilterWhere(['like', 'user_role_id', $this->user_role_id])
            ->andFilterWhere(['like', 'user_id', $this->user_id])
            ->andFilterWhere(['like', 'role_id', $this->role_id])
            ->andFilterWhere(['like', 'assigned_by', $this->assigned_by])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
