<?php

namespace frontend\modules\v1\controllers;

use common\models\ApiUser;
use common\models\Product;

class ProductController extends BaseController
{
    public function actionIndex()
    {
        $user = ApiUser::findOne(\Yii::$app->user->id);
        $products = Product::find(['active' => 1, ['app' => $user->app]])->all();
        return $this->respond(true, '', $products);
    }

}
