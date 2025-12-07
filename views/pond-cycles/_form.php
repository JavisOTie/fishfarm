<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PondCycles $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="pond-cycles-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'pond_cage_id')->textInput() ?>

    <?= $form->field($model, 'species_id')->textInput() ?>

    <?= $form->field($model, 'start_date')->textInput() ?>

    <?= $form->field($model, 'end_date')->textInput() ?>

    <?= $form->field($model, 'initial_stock')->textInput() ?>

    <?= $form->field($model, 'current_stock')->textInput() ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
