<?php

use app\models\BiosecurityLogs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BiosecurityLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Biosecurity Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="biosecurity-logs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Biosecurity Logs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'biosecurity_id',
            'farm_id',
            'date',
            'check_type',
            'performed_by',
            //'result',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, BiosecurityLogs $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'biosecurity_id' => $model->biosecurity_id]);
                 }
            ],
        ],
    ]); ?>


</div>
