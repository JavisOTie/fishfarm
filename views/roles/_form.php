<?php

use app\models\Users;
use yii\helpers\Html;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Roles $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $users List of users passed from controller */
?>

<div class="card shadow-lg p-4 mt-3" style="border-radius: 15px;">
    <h3 class="text-center mb-4">Assign User Role</h3>

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'],
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'role_id')->widget(Select2::class, [
            'data' => ArrayHelper::map(Users::find()->all(), 'user_id', 'full_name'),
            'options' => ['placeholder' => 'Select User'],
            'pluginOptions' => [
                'allowClear' => true,
            ],
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'role_name')->textInput([
            'maxlength' => true,
            'class' => 'form-control form-control-lg',
            'placeholder' => 'Enter Role Name'
        ]) ?>
    </div>

    <div class="col-md-12">
        <?= $form->field($model, 'description')->textarea([
            'rows' => 4,
            'class' => 'form-control form-control-lg',
            'placeholder' => 'Enter Description...'
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->textInput([
            'type' => 'datetime-local',
            'class' => 'form-control form-control-lg'
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'status')->dropDownList([
            'Active' => 'Active',
            'Inactive' => 'Inactive'
        ], [
            'prompt' => 'Select Status',
            'class' => 'form-select form-select-lg'
        ]) ?>
    </div>

    <div class="col-12 text-center mt-4">
        <?= Html::submitButton('Save Role', [
            'class' => 'btn btn-primary btn-lg px-5 shadow-sm'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
