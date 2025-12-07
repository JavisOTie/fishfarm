<?php

use app\models\FeedInventory;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FeedInventorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Feed Inventories';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="feed-inventory-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Feed Inventory', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'feed_id',
            'name',
            'supplier_id',
            'quantity_kg',
            'unit_cost',
            //'expiry_date',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FeedInventory $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'feed_id' => $model->feed_id]);
                 }
            ],
        ],
    ]); ?>


</div>
