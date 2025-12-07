<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\WaterQualityLogs $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="water-quality-logs-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'pond_cage_id')->textInput() ?>

    <?= $form->field($model, 'date')->textInput() ?>

    <?= $form->field($model, 'temperature_c')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'ph')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'dissolved_oxygen_mg')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'notes')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
