<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductionForecasts $model */

$this->title = 'Update Production Forecasts: ' . $model->forecast_id;
$this->params['breadcrumbs'][] = ['label' => 'Production Forecasts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->forecast_id, 'url' => ['view', 'forecast_id' => $model->forecast_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="production-forecasts-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
