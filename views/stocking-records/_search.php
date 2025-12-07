<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\StockingRecordsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="stocking-records-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'stocking_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'date_stocked') ?>

    <?= $form->field($model, 'species_id') ?>

    <?= $form->field($model, 'quantity') ?>

    <?php // echo $form->field($model, 'source') ?>

    <?php // echo $form->field($model, 'cost') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
