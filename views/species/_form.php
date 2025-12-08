<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

// Kartik Widgets
use kartik\range\RangeInput;
use kartik\editors\Summernote;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Species $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="species-form card shadow p-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'],
    ]); ?>

    <!-- Name -->
    <div class="col-md-6">
        <?= $form->field($model, 'name')->textInput([
            'maxlength' => true,
            'class' => 'form-control'
        ]) ?>
    </div>

    <!-- Common Name -->
    <div class="col-md-6">
        <?= $form->field($model, 'common_name')->textInput([
            'maxlength' => true,
            'class' => 'form-control'
        ]) ?>
    </div>

    <!-- Description using Summernote -->
    <div class="col-md-12">
        <?= $form->field($model, 'description')->widget(Summernote::class, [
            'options' => ['placeholder' => 'Enter species description...'],
            'container' => ['class' => 'kv-editor-container'],
        ]) ?>
    </div>

    <!-- Optimal Temperature -->
    <div class="col-md-6">
        <?= $form->field($model, 'optimal_temp')->widget(RangeInput::class, [
            'html5Options' => ['min' => 1, 'max' => 100],
            'addon' => [
                'append' => [
                    'content' => '<span class="badge bg-primary">°C</span>',
                    'asButton' => false,
                ]
            ],
        ]) ?>
    </div>

    <!-- Optimal pH -->
    <div class="col-md-6">
        <?= $form->field($model, 'optimal_ph')->widget(RangeInput::class, [
            'html5Options' => ['min' => 1, 'max' => 7],
            'addon' => [
                'append' => [
                    'content' => '<span class="badge bg-info">pH</span>',
                    'asButton' => false,
                ]
            ],
        ]) ?>
    </div>

    <!-- Created At DateTime Picker -->
    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->widget(DateTimePicker::class, [
            'type' => DateTimePicker::TYPE_INPUT,
            'options' => ['placeholder' => 'Select date and time...'],
            'pluginOptions' => [
                'autoclose' => true,
                'todayHighlight' => true,
                'todayBtn' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss',
            ],
        ]) ?>
    </div>

    <!-- Submit -->
    <div class="col-md-12 text-end mt-3">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
