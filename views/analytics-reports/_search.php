<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AnalyticsReportsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="analytics-reports-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'report_id') ?>

    <?= $form->field($model, 'report_name') ?>

    <?= $form->field($model, 'report_type') ?>

    <?= $form->field($model, 'generated_date') ?>

    <?= $form->field($model, 'period_start') ?>

    <?php // echo $form->field($model, 'period_end') ?>

    <?php // echo $form->field($model, 'file_path') ?>

    <?php // echo $form->field($model, 'generated_by') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
