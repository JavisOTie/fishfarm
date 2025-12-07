<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HealthTreatmentLogs $model */

$this->title = 'Update Health Treatment Logs: ' . $model->treatment_id;
$this->params['breadcrumbs'][] = ['label' => 'Health Treatment Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->treatment_id, 'url' => ['view', 'treatment_id' => $model->treatment_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="health-treatment-logs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
