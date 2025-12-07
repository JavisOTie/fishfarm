<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\MortalityLogs $model */

$this->title = 'Update Mortality Logs: ' . $model->mortality_id;
$this->params['breadcrumbs'][] = ['label' => 'Mortality Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->mortality_id, 'url' => ['view', 'mortality_id' => $model->mortality_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mortality-logs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
