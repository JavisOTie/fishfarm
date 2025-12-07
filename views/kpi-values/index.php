<?php

use app\models\KpiValues;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\KpiValuesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Kpi Values';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kpi-values-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Kpi Values', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'kpi_value_id',
            'kpi_id',
            'farm_id',
            'date',
            'actual_value',
            //'recorded_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, KpiValues $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'kpi_value_id' => $model->kpi_value_id]);
                 }
            ],
        ],
    ]); ?>


</div>
