<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\AnalyticsReports;

/** @var yii\web\View $this */
/** @var app\models\AnalyticsReportsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Analytics Reports';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="analytics-reports-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Analytics Reports', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'report_id',
            'report_name',
            'report_type',
            'generated_date',
            'period_start',
            'period_end',
            'file_path',
            'generated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, AnalyticsReports $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'report_id' => $model->report_id]);
                 }
            ],
        ],
    ]); ?>


</div>
