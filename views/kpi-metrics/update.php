<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\KpiMetrics $model */

$this->title = 'Update Kpi Metrics: ' . $model->kpi_id;
$this->params['breadcrumbs'][] = ['label' => 'Kpi Metrics', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->kpi_id, 'url' => ['view', 'kpi_id' => $model->kpi_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="kpi-metrics-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
