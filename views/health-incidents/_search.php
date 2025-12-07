<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\HealthIncidentsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="health-incidents-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'incident_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'incident_type') ?>

    <?= $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'staff_id') ?>

    <?php // echo $form->field($model, 'resolution') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
