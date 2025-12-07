<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FeedInventory $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Feed Inventories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="feed-inventory-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'feed_id' => $model->feed_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'feed_id' => $model->feed_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'feed_id',
            'name',
            'supplier_id',
            'quantity_kg',
            'unit_cost',
            'expiry_date',
            'status',
        ],
    ]) ?>

</div>
