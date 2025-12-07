<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BiosecurityLogsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="biosecurity-logs-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'biosecurity_id') ?>

    <?= $form->field($model, 'farm_id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'check_type') ?>

    <?= $form->field($model, 'performed_by') ?>

    <?php // echo $form->field($model, 'result') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
