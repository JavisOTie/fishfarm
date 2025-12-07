<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\KpiValuesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="kpi-values-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'kpi_value_id') ?>

    <?= $form->field($model, 'kpi_id') ?>

    <?= $form->field($model, 'farm_id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'actual_value') ?>

    <?php // echo $form->field($model, 'recorded_by') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
