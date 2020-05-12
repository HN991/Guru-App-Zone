<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\ApiUser;

/* @var $this yii\web\View */
/* @var $searchModel common\models\TransactionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Transactions';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaction-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <!-- < ?= Html::a('Create Transaction', ['create'], ['class' => 'btn btn-success']) ?> -->
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'userid',
            [
                'attribute' => 'userid',
                'label' => 'Phone',
                'value' => function($model){
                    return ApiUser::findOne($model->userid)->phone;
                }
            ],
            'product',
            'amount',
            //'method',
            //'payment_reference',
            'payment_status',
            'created_at',
            'updated_at',
        ],
    ]); ?>
</div>
