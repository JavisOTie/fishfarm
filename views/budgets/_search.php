<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BudgetsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="budgets-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'budget_id') ?>

    <?= $form->field($model, 'farm_id') ?>

    <?= $form->field($model, 'budget_year') ?>

    <?= $form->field($model, 'category') ?>

    <?= $form->field($model, 'allocated_amount') ?>

    <?php // echo $form->field($model, 'spent_amount') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
