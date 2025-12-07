<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\WelfareChecks $model */

$this->title = 'Update Welfare Checks: ' . $model->check_id;
$this->params['breadcrumbs'][] = ['label' => 'Welfare Checks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->check_id, 'url' => ['view', 'check_id' => $model->check_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="welfare-checks-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
