<?php

use app\models\HarvestRecords;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\HarvestRecordsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Harvest Records';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="harvest-records-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Harvest Records', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'harvest_id',
            'cycle_id',
            'harvest_date',
            'quantity_kg',
            'market_price',
            //'staff_id',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, HarvestRecords $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'harvest_id' => $model->harvest_id]);
                 }
            ],
        ],
    ]); ?>


</div>
