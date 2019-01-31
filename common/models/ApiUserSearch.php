<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ApiUser;

/**
 * ApiUserSearch represents the model behind the search form of `common\models\ApiUser`.
 */
class ApiUserSearch extends ApiUser
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'app', 'confirmed', 'email_verified', 'phone_verified', 'blocked'], 'integer'],
            [['auth', 'auth_reference', 'displayName', 'username', 'email', 'phone', 'password', 'meta', 'hps', 'created_at', 'updated_at'], 'safe'],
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
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = ApiUser::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'app' => $this->app,
            'confirmed' => $this->confirmed,
            'email_verified' => $this->email_verified,
            'phone_verified' => $this->phone_verified,
            'blocked' => $this->blocked,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'auth', $this->auth])
            ->andFilterWhere(['like', 'auth_reference', $this->auth_reference])
            ->andFilterWhere(['like', 'displayName', $this->displayName])
            ->andFilterWhere(['like', 'username', $this->username])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'password', $this->password])
            ->andFilterWhere(['like', 'meta', $this->meta])
            ->andFilterWhere(['like', 'hps', $this->hps]);

        if($app = App::findOne(['owner' => \Yii::$app->user->id])){
            $query->andFilterWhere(['app' => $app->id]);
        }

        return $dataProvider;
    }
}
