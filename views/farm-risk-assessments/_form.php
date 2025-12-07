<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\FarmRiskAssessments $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="farm-risk-assessments-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'farm_id')->textInput() ?>

    <?= $form->field($model, 'assessment_date')->textInput() ?>

    <?= $form->field($model, 'risk_level')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'risk_type')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'mitigation_plan')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
