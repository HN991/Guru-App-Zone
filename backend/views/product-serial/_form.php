<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Product;

/* @var $this yii\web\View */
/* @var $model common\models\ProductSerial */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-serial-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product')->dropdownList(ArrayHelper::map(Product::find()->where(['app' => $app])->cache(3600)->asArray()->all(), 'id', 'name'), ['prompt'=>'Select a product...', 'options' => ["$model->product"=>['selected'=>true]] ]); ?>

    <?= $form->field($model, 'serial')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'count')->textInput(['value'=> $model->count > 0 ? $model->count : 1]) ?>

    <!-- < ?= $form->field($model, 'usage')->textInput(['value'=>0]) ?> -->

    <?php 
        $options = $model->active === 0 ? [] : ['checked'=> "checked"];
    ?>

    <?= $form->field($model, 'active')->checkBox($options) ?>

    <!-- < ?= $form->field($model, 'created_at')->textInput() ?>

    < ?= $form->field($model, 'updated_at')->textInput() ?> -->

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
