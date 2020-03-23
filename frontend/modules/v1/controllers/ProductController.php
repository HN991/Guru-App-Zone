<?php

namespace frontend\modules\v1\controllers;

use common\models\ApiUser;
use common\models\Product;

class ProductController extends BaseController
{
    public function actionIndex()
    {
        $user = ApiUser::findOne(\Yii::$app->user->id);
        $params = ['app' => $user->app ];
        
        //$params['active'] = isset(\Yii::$app->production) && \Yii::$app->production == false ? 1 : 0;
        $params['active'] = 1;
        
        $productid = $this->getParam('product');
        if (!empty($productid) && $productid > 0) {
            $params['id'] = $productid;
        }

        $group = $this->getParam('group');
        if (!empty($group)) {
            $params['group'] = $group;
        }

        $meta = $this->getParam('meta');
        if (!empty($meta)) {
            $params['meta'] = $meta;
        }

        $products = Product::findAll($params);

        return $this->respond(true, '', $products);
    }

}
