<?php

use app\models\HealthIncidents;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\HealthIncidentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Health Incidents';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="health-incidents-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Health Incidents', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'incident_id',
            'cycle_id',
            'date',
            'incident_type',
            'description:ntext',
            //'staff_id',
            //'resolution:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, HealthIncidents $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'incident_id' => $model->incident_id]);
                 }
            ],
        ],
    ]); ?>


</div>
