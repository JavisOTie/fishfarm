<?php

use app\models\Invoices;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\InvoicesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Invoices';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="invoices-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Invoices', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'invoice_id',
            'sale_id',
            'invoice_number',
            'issue_date',
            'due_date',
            //'amount',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Invoices $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'invoice_id' => $model->invoice_id]);
                 }
            ],
        ],
    ]); ?>


</div>
