<?php

use app\models\WelfareChecks;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\WelfareChecksSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Welfare Checks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="welfare-checks-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Welfare Checks', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'check_id',
            'cycle_id',
            'date',
            'condition',
            'notes:ntext',
            //'staff_id',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, WelfareChecks $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'check_id' => $model->check_id]);
                 }
            ],
        ],
    ]); ?>


</div>
