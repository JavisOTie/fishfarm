<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FeedingLogs $model */

$this->title = 'Update Feeding Logs: ' . $model->feeding_id;
$this->params['breadcrumbs'][] = ['label' => 'Feeding Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->feeding_id, 'url' => ['view', 'feeding_id' => $model->feeding_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="feeding-logs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
