<?php

use app\models\StockingRecords;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\StockingRecordsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Stocking Records';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stocking-records-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Stocking Records', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'stocking_id',
            'cycle_id',
            'date_stocked',
            'species_id',
            'quantity',
            //'source',
            //'cost',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, StockingRecords $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'stocking_id' => $model->stocking_id]);
                 }
            ],
        ],
    ]); ?>


</div>
