<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Problem;

/**
 * ProblemSearch represents the model behind the search form of `app\models\Problem`.
 */
class ProblemSearch extends Problem
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_problem', 'id_user', 'id_category'], 'integer'],
            [['name_problem', 'description_problem', 'timestamp_problem', 'status_problem', 'photo_before', 'photo_after'], 'safe'],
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
        $query = Problem::find();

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
            'id_problem' => $this->id_problem,
            'timestamp_problem' => $this->timestamp_problem,
            'id_user' => $this->id_user,
            'id_category' => $this->id_category,
        ]);

        $query->andFilterWhere(['like', 'name_problem', $this->name_problem])
            ->andFilterWhere(['like', 'description_problem', $this->description_problem])
            ->andFilterWhere(['like', 'status_problem', $this->status_problem])
            ->andFilterWhere(['like', 'photo_before', $this->photo_before])
            ->andFilterWhere(['like', 'photo_after', $this->photo_after]);

        return $dataProvider;
    }
    public function searchForUser($params, $id_user)
    {
        $query = Problem::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andWhere(['id_user' => $id_user]);
        $query->orderBy(['timestamp_problem' => SORT_DESC]);

        // grid filtering conditions
        $query->andFilterWhere([
            'id_problem' => $this->id_problem,
            'timestamp_problem' => $this->timestamp_problem,
            'id_category' => $this->id_category,
        ]);

        $query->andFilterWhere(['like', 'name_problem', $this->name_problem])
            ->andFilterWhere(['like', 'description_problem', $this->description_problem])
            ->andFilterWhere(['like', 'status_problem', $this->status_problem])
            ->andFilterWhere(['like', 'photo_before', $this->photo_before])
            ->andFilterWhere(['like', 'photo_after', $this->photo_after]);

        return $dataProvider;
    }
}
