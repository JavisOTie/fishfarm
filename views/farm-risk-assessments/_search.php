<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\FarmRiskAssessmentsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="farm-risk-assessments-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'assessment_id') ?>

    <?= $form->field($model, 'farm_id') ?>

    <?= $form->field($model, 'assessment_date') ?>

    <?= $form->field($model, 'risk_level') ?>

    <?= $form->field($model, 'risk_type') ?>

    <?php // echo $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'mitigation_plan') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
