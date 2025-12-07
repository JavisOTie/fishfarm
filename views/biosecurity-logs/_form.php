<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BiosecurityLogs $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="biosecurity-logs-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'farm_id')->textInput() ?>

    <?= $form->field($model, 'date')->textInput() ?>

    <?= $form->field($model, 'check_type')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'performed_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'result')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'notes')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
