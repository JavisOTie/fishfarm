<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\FeedingLogsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="feeding-logs-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'feeding_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'feed_type') ?>

    <?= $form->field($model, 'quantity_kg') ?>

    <?php // echo $form->field($model, 'staff_id') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
