<?php

use app\models\FarmUnits;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FarmUnitsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Farm Units';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-units-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Farm Units', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'unit_id',
            'farm_id',
            'unit_name',
            'unit_type',
            'capacity',
            //'created_at',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FarmUnits $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'unit_id' => $model->unit_id]);
                 }
            ],
        ],
    ]); ?>


</div>
