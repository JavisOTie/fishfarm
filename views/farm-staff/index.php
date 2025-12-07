<?php

use app\models\FarmStaff;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FarmStaffSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Farm Staff';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-staff-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Farm Staff', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'staff_id',
            'full_name',
            'farm_id',
            'role',
            'email:email',
            //'phone_number',
            //'date_joined',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FarmStaff $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'staff_id' => $model->staff_id]);
                 }
            ],
        ],
    ]); ?>


</div>
