<?php

use app\models\MortalityLogs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\MortalityLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Mortality Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mortality-logs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Mortality Logs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'mortality_id',
            'cycle_id',
            'date',
            'quantity',
            'cause',
            //'reported_by',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, MortalityLogs $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'mortality_id' => $model->mortality_id]);
                 }
            ],
        ],
    ]); ?>


</div>
