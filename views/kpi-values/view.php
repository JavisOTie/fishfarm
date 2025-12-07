<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\KpiValues $model */

$this->title = $model->kpi_value_id;
$this->params['breadcrumbs'][] = ['label' => 'Kpi Values', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="kpi-values-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'kpi_value_id' => $model->kpi_value_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'kpi_value_id' => $model->kpi_value_id], [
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
            'kpi_value_id',
            'kpi_id',
            'farm_id',
            'date',
            'actual_value',
            'recorded_by',
        ],
    ]) ?>

</div>
