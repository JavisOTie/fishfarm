<?php

use app\models\Budgets;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BudgetsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Budgets';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="budgets-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Budgets', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'budget_id',
            'farm_id',
            'budget_year',
            'category',
            'allocated_amount',
            //'spent_amount',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Budgets $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'budget_id' => $model->budget_id]);
                 }
            ],
        ],
    ]); ?>


</div>
