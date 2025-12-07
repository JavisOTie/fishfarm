<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RecommendationsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="recommendations-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'recommendation_id') ?>

    <?= $form->field($model, 'cycle_id') ?>

    <?= $form->field($model, 'recommendation_date') ?>

    <?= $form->field($model, 'type') ?>

    <?= $form->field($model, 'priority') ?>

    <?php // echo $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
