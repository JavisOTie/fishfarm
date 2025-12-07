<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TreatmentSchedules $model */

$this->title = 'Update Treatment Schedules: ' . $model->schedule_id;
$this->params['breadcrumbs'][] = ['label' => 'Treatment Schedules', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->schedule_id, 'url' => ['view', 'schedule_id' => $model->schedule_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="treatment-schedules-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
