<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\FeedInventorySearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="feed-inventory-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'feed_id') ?>

    <?= $form->field($model, 'name') ?>

    <?= $form->field($model, 'supplier_id') ?>

    <?= $form->field($model, 'quantity_kg') ?>

    <?= $form->field($model, 'unit_cost') ?>

    <?php // echo $form->field($model, 'expiry_date') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
