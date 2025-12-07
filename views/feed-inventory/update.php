<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FeedInventory $model */

$this->title = 'Update Feed Inventory: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Feed Inventories', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'feed_id' => $model->feed_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="feed-inventory-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
