<?php

use app\models\DashboardModules;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\DashboardModulesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Dashboard Modules';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="dashboard-modules-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Dashboard Modules', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'module_id',
            'module_name',
            'description:ntext',
            'default_columns',
            'refresh_rate',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, DashboardModules $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'module_id' => $model->module_id]);
                 }
            ],
        ],
    ]); ?>


</div>
