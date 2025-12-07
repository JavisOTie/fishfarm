<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PurchaseOrdersSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="purchase-orders-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'po_id') ?>

    <?= $form->field($model, 'supplier_id') ?>

    <?= $form->field($model, 'order_date') ?>

    <?= $form->field($model, 'total_amount') ?>

    <?= $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'expected_delivery') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
