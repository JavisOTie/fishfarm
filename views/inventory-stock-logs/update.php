<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InventoryStockLogs $model */

$this->title = 'Update Inventory Stock Logs: ' . $model->log_id;
$this->params['breadcrumbs'][] = ['label' => 'Inventory Stock Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->log_id, 'url' => ['view', 'log_id' => $model->log_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="inventory-stock-logs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
