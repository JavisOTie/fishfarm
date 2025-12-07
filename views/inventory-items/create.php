<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InventoryItems $model */

$this->title = 'Create Inventory Items';
$this->params['breadcrumbs'][] = ['label' => 'Inventory Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-items-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
