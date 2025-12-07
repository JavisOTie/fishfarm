<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TreatmentSchedulesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="treatment-schedules-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'schedule_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'treatment_type') ?>

    <?= $form->field($model, 'scheduled_date') ?>

    <?= $form->field($model, 'frequency_days') ?>

    <?php // echo $form->field($model, 'medication') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
