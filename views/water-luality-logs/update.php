<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\WaterQualityLogs $model */

$this->title = 'Update Water Quality Logs: ' . $model->water_quality_id;
$this->params['breadcrumbs'][] = ['label' => 'Water Quality Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->water_quality_id, 'url' => ['view', 'water_quality_id' => $model->water_quality_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="water-quality-logs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
