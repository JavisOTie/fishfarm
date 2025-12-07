<?php

use app\models\ProductionForecasts;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ProductionForecastsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Production Forecasts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="production-forecasts-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Production Forecasts', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'forecast_id',
            'farm_id',
            'species_id',
            'forecast_date',
            'predicted_yield',
            //'confidence_level',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, ProductionForecasts $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'forecast_id' => $model->forecast_id]);
                 }
            ],
        ],
    ]); ?>


</div>
