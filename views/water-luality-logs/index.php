<?php

use app\models\WaterQualityLogs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\WaterQualityLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Water Quality Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="water-quality-logs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Water Quality Logs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'water_quality_id',
            'pond_cage_id',
            'date',
            'temperature_c',
            'ph',
            //'dissolved_oxygen_mg',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, WaterQualityLogs $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'water_quality_id' => $model->water_quality_id]);
                 }
            ],
        ],
    ]); ?>


</div>
