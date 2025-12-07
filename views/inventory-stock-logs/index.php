<?php

use app\models\InventoryStockLogs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\InventoryStockLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Inventory Stock Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-stock-logs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Inventory Stock Logs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'log_id',
            'item_id',
            'change_type',
            'quantity',
            'reference_id',
            //'log_date',
            //'notes:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, InventoryStockLogs $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'log_id' => $model->log_id]);
                 }
            ],
        ],
    ]); ?>


</div>
