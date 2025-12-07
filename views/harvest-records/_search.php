<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\HarvestRecordsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="harvest-records-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'harvest_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'harvest_date') ?>

    <?= $form->field($model, 'quantity_kg') ?>

    <?= $form->field($model, 'market_price') ?>

    <?php // echo $form->field($model, 'staff_id') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
