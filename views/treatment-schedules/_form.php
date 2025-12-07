<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TreatmentSchedules $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="treatment-schedules-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'cycle_id')->textInput() ?>

    <?= $form->field($model, 'treatment_type')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'scheduled_date')->textInput() ?>

    <?= $form->field($model, 'frequency_days')->textInput() ?>

    <?= $form->field($model, 'medication')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
