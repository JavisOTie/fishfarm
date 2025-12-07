<?php

use app\models\PondCycles;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PondCyclesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Pond Cycles';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pond-cycles-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Pond Cycles', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'cycle_id',
            'pond_cage_id',
            'species_id',
            'start_date',
            'end_date',
            //'initial_stock',
            //'current_stock',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PondCycles $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'cycle_id' => $model->cycle_id]);
                 }
            ],
        ],
    ]); ?>


</div>
