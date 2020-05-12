<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;

use kartik\export\ExportMenu;
use kartik\daterange\DateRangePicker;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ApiUserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Api Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="api-user-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    <?php $cols = [
            'id',
            'auth',
            'auth_reference',
            'displayName',
            //'username',
            'email',
            'phone',
            //'password',
            //'meta',
            //'confirmed',
            'email_verified',
            'phone_verified',
            //'hps',
            'blocked',
            [
                'attribute' => 'created_at',
                'filter'=> DateRangePicker::widget([
                    'model'=>$searchModel,
                    'options' => ['class' => 'form-control', 'placeholder' => 'Date range', 'autocomplete' => 'off'],
                    'attribute' => 'created_at',
                    'convertFormat'=>true,
                    'pluginOptions'=> [
                        'locale'=>['format' => 'Y-m-d'],
                    ],
                ]),
            ],
            //'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
    ];
    
    echo ExportMenu::widget([
        'dataProvider' => $dataProvider,
        'columns' => $cols
    ]);
    
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => $cols,
        'pjax'=>true,
    ]); ?>
</div>
