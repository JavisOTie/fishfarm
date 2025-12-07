<?php

use app\models\TreatmentSchedules;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\TreatmentSchedulesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Treatment Schedules';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="treatment-schedules-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Treatment Schedules', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'schedule_id',
            'cycle_id',
            'treatment_type',
            'scheduled_date',
            'frequency_days',
            //'medication',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, TreatmentSchedules $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'schedule_id' => $model->schedule_id]);
                 }
            ],
        ],
    ]); ?>


</div>
