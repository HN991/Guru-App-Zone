<?php

namespace frontend\modules\v1\controllers;

use common\models\ApiUser;
use common\models\Product;

class ProductController extends BaseController
{
    public function actionIndex()
    {
        $user = ApiUser::findOne(\Yii::$app->user->id);
        $params = ['active' => 1, 'app' => $user->app ];
        
        $productid = $this->getParam('product');
        if (!empty($productid) && $productid > 0) {
            $params['id'] = $productid;
        }

        $meta = $this->getParam('meta');
        if (!empty($meta) && $meta > 0) {
            $params['meta'] = $meta;
        }

        $products = Product::findAll($params);

        return $this->respond(true, '', $products);
    }

}
