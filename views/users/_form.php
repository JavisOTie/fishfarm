<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Users $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="users-form card shadow p-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3']
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'user_id')->textInput(['maxlength' => true, 'class' => 'form-control'])->label('User ID') ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'username')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'password_hash')->passwordInput(['maxlength' => true, 'class' => 'form-control'])->label('Password') ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'full_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->widget(DateTimePicker::class, [
            'options' => ['placeholder' => 'Select date and time...', 'class' => 'form-control'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss'
            ]
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'status')->dropDownList([
            'active' => 'Active',
            'inactive' => 'Inactive',
        ], ['prompt' => 'Select Status', 'class' => 'form-select']) ?>
    </div>

    <div class="col-12 text-end mt-3">
        <?= Html::submitButton('Save User', ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
