<?php

use app\models\KpiMetrics;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\KpiMetricsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Kpi Metrics';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kpi-metrics-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Kpi Metrics', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'kpi_id',
            'metric_name',
            'unit',
            'target_value',
            'description:ntext',
            //'frequency',
            //'category',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, KpiMetrics $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'kpi_id' => $model->kpi_id]);
                 }
            ],
        ],
    ]); ?>


</div>
