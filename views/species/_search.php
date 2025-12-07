<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\SpeciesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="species-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'species_id') ?>

    <?= $form->field($model, 'name') ?>

    <?= $form->field($model, 'common_name') ?>

    <?= $form->field($model, 'description') ?>

    <?= $form->field($model, 'optimal_temp') ?>

    <?php // echo $form->field($model, 'optimal_ph') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
