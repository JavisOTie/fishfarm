<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HealthTreatmentLogs $model */

$this->title = 'Create Health Treatment Logs';
$this->params['breadcrumbs'][] = ['label' => 'Health Treatment Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="health-treatment-logs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
