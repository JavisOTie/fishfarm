<?php

use app\models\PondsOrCages;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PondsOrCagesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Ponds Or Cages';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ponds-or-cages-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Ponds Or Cages', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'pond_cage_id',
            'unit_id',
            'name',
            'type',
            'size_m2',
            //'depth_m',
            //'created_at',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PondsOrCages $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'pond_cage_id' => $model->pond_cage_id]);
                 }
            ],
        ],
    ]); ?>


</div>
