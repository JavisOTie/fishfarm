<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\LabTestResultsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lab-test-results-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'test_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'test_date') ?>

    <?= $form->field($model, 'test_type') ?>

    <?= $form->field($model, 'parameter') ?>

    <?php // echo $form->field($model, 'result_value') ?>

    <?php // echo $form->field($model, 'unit') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
