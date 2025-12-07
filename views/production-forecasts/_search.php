<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProductionForecastsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="production-forecasts-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'forecast_id') ?>

    <?= $form->field($model, 'farm_id') ?>

    <?= $form->field($model, 'species_id') ?>

    <?= $form->field($model, 'forecast_date') ?>

    <?= $form->field($model, 'predicted_yield') ?>

    <?php // echo $form->field($model, 'confidence_level') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
