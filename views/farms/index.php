<?php

use app\models\Farms;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FarmsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Farms';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farms-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Farms', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'farm_id',
            'farm_name',
            'location',
            'owner_id',
            'size_hectares',
            //'created_at',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Farms $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'farm_id' => $model->farm_id]);
                 }
            ],
        ],
    ]); ?>


</div>
