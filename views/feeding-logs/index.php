<?php

use app\models\FeedingLogs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FeedingLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Feeding Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="feeding-logs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Feeding Logs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'feeding_id',
            'cycle_id',
            'date',
            'feed_type',
            'quantity_kg',
            //'staff_id',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FeedingLogs $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'feeding_id' => $model->feeding_id]);
                 }
            ],
        ],
    ]); ?>


</div>
