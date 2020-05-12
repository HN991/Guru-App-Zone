<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

use common\models\Product;
/* @var $this yii\web\View */
/* @var $searchModel common\models\ProductSerialSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Product Serials';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-serial-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Product Serial', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            [
                'attribute' => 'product',
                'value' => function ($model){
                    return Product::findOne($model->product)->name;
                }
            ],
            'serial',
            'count',
            'usage',
            'active',
            'created_at',
            'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
