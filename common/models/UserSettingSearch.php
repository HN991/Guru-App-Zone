<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\UserSetting;

/**
 * UserSettingSearch represents the model behind the search form of `common\models\UserSetting`.
 */
class UserSettingSearch extends UserSetting
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'userid'], 'integer'],
            [['name', 'type', 'value', 'created_at', 'updated_at'], 'safe'],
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
        $query = UserSetting::find();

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
            'userid' => $this->userid,
            //'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        if (isset($this->created_at) && strpos($this->created_at, "-") > 0){
            $expl = explode(" - ", $this->created_at);
            $start = date('Y-m-d H:i:s', strtotime($expl[0]." 00:00:00") );
            $end = date('Y-m-d H:i:s', strtotime($expl[1]." 23:59:59"));
            $query->andFilterWhere(['between', 'created_at', $start, $end]);
        }

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'value', $this->value]);

        if($app = App::findOne(['owner' => \Yii::$app->user->id])){
            $query->andFilterWhere(['app' => $app->id]);
        }

        return $dataProvider;
    }
}
