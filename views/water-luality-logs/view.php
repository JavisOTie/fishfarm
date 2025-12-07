<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\WaterQualityLogs $model */

$this->title = $model->water_quality_id;
$this->params['breadcrumbs'][] = ['label' => 'Water Quality Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="water-quality-logs-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'water_quality_id' => $model->water_quality_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'water_quality_id' => $model->water_quality_id], [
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
            'water_quality_id',
            'pond_cage_id',
            'date',
            'temperature_c',
            'ph',
            'dissolved_oxygen_mg',
            'notes:ntext',
        ],
    ]) ?>

</div>
