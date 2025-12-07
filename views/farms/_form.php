<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Farms $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="farms-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'farm_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'owner_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'size_hectares')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
