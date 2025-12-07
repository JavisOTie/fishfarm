<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AnalyticsReports $model */

$this->title = 'Update Analytics Reports: ' . $model->report_id;
$this->params['breadcrumbs'][] = ['label' => 'Analytics Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->report_id, 'url' => ['view', 'report_id' => $model->report_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="analytics-reports-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
