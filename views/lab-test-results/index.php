<?php

use app\models\LabTestResults;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\LabTestResultsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Lab Test Results';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lab-test-results-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Lab Test Results', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'test_id',
            'cycle_id',
            'test_date',
            'test_type',
            'parameter',
            //'result_value',
            //'unit',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, LabTestResults $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'test_id' => $model->test_id]);
                 }
            ],
        ],
    ]); ?>


</div>
