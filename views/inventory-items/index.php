<?php

use app\models\InventoryItems;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\InventoryItemsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Inventory Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-items-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Inventory Items', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'item_id',
            'name',
            'category',
            'unit',
            'reorder_level',
            //'current_stock',
            //'last_updated',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, InventoryItems $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'item_id' => $model->item_id]);
                 }
            ],
        ],
    ]); ?>


</div>
