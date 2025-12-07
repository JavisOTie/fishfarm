<?php

use app\models\HealthTreatmentLogs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\HealthTreatmentLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Health Treatment Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="health-treatment-logs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Health Treatment Logs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'treatment_id',
            'cycle_id',
            'date',
            'treatment_type',
            'medication',
            //'dosage',
            //'administered_by',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, HealthTreatmentLogs $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'treatment_id' => $model->treatment_id]);
                 }
            ],
        ],
    ]); ?>


</div>
