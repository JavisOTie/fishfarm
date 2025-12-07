<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FarmAssets $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Farm Assets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="farm-assets-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'asset_id' => $model->asset_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'asset_id' => $model->asset_id], [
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
            'asset_id',
            'farm_id',
            'name',
            'asset_type',
            'purchase_date',
            'value',
            'condition',
            'status',
        ],
    ]) ?>

</div>
