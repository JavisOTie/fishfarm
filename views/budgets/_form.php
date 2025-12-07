<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Budgets $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="budgets-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'farm_id')->textInput() ?>

    <?= $form->field($model, 'budget_year')->textInput() ?>

    <?= $form->field($model, 'category')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'allocated_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'spent_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
