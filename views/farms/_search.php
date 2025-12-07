<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\FarmsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="farms-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'farm_id') ?>

    <?= $form->field($model, 'farm_name') ?>

    <?= $form->field($model, 'location') ?>

    <?= $form->field($model, 'owner_id') ?>

    <?= $form->field($model, 'size_hectares') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
