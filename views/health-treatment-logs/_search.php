<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\HealthTreatmentLogsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="health-treatment-logs-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'treatment_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'treatment_type') ?>

    <?= $form->field($model, 'medication') ?>

    <?php // echo $form->field($model, 'dosage') ?>

    <?php // echo $form->field($model, 'administered_by') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
