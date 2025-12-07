<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InventoryStockLogs $model */

$this->title = 'Create Inventory Stock Logs';
$this->params['breadcrumbs'][] = ['label' => 'Inventory Stock Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-stock-logs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
