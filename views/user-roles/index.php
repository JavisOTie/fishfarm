<?php

use app\models\UserRoles;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\UserRolesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'User Roles';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-roles-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create User Roles', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'user_role_id',
            'user_id',
            'role_id',
            'assigned_by',
            'assigned_at',
            //'expires_at',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, UserRoles $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'user_role_id' => $model->user_role_id]);
                 }
            ],
        ],
    ]); ?>


</div>
