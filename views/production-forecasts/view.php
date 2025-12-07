<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\ProductionForecasts $model */

$this->title = $model->forecast_id;
$this->params['breadcrumbs'][] = ['label' => 'Production Forecasts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="production-forecasts-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'forecast_id' => $model->forecast_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'forecast_id' => $model->forecast_id], [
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
            'forecast_id',
            'farm_id',
            'species_id',
            'forecast_date',
            'predicted_yield',
            'confidence_level',
            'notes:ntext',
        ],
    ]) ?>

</div>
