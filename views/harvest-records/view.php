<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\HarvestRecords $model */

$this->title = $model->harvest_id;
$this->params['breadcrumbs'][] = ['label' => 'Harvest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="harvest-records-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'harvest_id' => $model->harvest_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'harvest_id' => $model->harvest_id], [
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
            'harvest_id',
            'cycle_id',
            'harvest_date',
            'quantity_kg',
            'market_price',
            'staff_id',
            'notes:ntext',
        ],
    ]) ?>

</div>
