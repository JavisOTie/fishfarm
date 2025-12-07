<?php

use app\models\Species;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\SpeciesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Species';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="species-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Species', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'species_id',
            'name',
            'common_name',
            'description:ntext',
            'optimal_temp',
            //'optimal_ph',
            //'created_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Species $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'species_id' => $model->species_id]);
                 }
            ],
        ],
    ]); ?>


</div>
