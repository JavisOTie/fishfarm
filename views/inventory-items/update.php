<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InventoryItems $model */

$this->title = 'Update Inventory Items: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Inventory Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'item_id' => $model->item_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="inventory-items-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
