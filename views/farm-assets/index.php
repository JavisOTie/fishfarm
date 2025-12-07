<?php

use app\models\FarmAssets;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FarmAssetsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Farm Assets';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-assets-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Farm Assets', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'asset_id',
            'farm_id',
            'name',
            'asset_type',
            'purchase_date',
            //'value',
            //'condition',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FarmAssets $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'asset_id' => $model->asset_id]);
                 }
            ],
        ],
    ]); ?>


</div>
