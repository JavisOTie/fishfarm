<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\WaterQualityLogs $model */

$this->title = 'Create Water Quality Logs';
$this->params['breadcrumbs'][] = ['label' => 'Water Quality Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="water-quality-logs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
