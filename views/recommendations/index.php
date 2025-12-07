<?php

use app\models\Recommendations;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RecommendationsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Recommendations';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="recommendations-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Recommendations', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'recommendation_id',
            'cycle_id',
            'recommendation_date',
            'type',
            'priority',
            //'description:ntext',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Recommendations $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'recommendation_id' => $model->recommendation_id]);
                 }
            ],
        ],
    ]); ?>


</div>
