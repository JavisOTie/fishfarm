<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProductionForecasts $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="production-forecasts-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'farm_id')->textInput() ?>

    <?= $form->field($model, 'species_id')->textInput() ?>

    <?= $form->field($model, 'forecast_date')->textInput() ?>

    <?= $form->field($model, 'predicted_yield')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'confidence_level')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'notes')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
