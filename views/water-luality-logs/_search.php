<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\WaterQualityLogsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="water-quality-logs-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'water_quality_id') ?>

    <?= $form->field($model, 'pond_cage_id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'temperature_c') ?>

    <?= $form->field($model, 'ph') ?>

    <?php // echo $form->field($model, 'dissolved_oxygen_mg') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
