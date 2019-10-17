<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ProductSerial */

$this->title = 'Create Product Serial';
$this->params['breadcrumbs'][] = ['label' => 'Product Serials', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-serial-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'app' => $app,
    ]) ?>

</div>
