<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StockingRecords $model */

$this->title = $model->stocking_id;
$this->params['breadcrumbs'][] = ['label' => 'Stocking Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="stocking-records-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'stocking_id' => $model->stocking_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'stocking_id' => $model->stocking_id], [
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
            'stocking_id',
            'cycle_id',
            'date_stocked',
            'species_id',
            'quantity',
            'source',
            'cost',
        ],
    ]) ?>

</div>
