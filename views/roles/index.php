<?php

use yii\helpers\Url;
use app\models\Roles;
use app\models\Users;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\RolesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Roles';
$this->params['breadcrumbs'][] = $this->title;

// Fetch all users for Select2 filter
$users = ArrayHelper::map(Users::find()->all(), 'user_id', 'full_name');

?>
<div class="card shadow-lg p-4 mt-3" style="border-radius: 10px;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="m-0"><?= Html::encode($this->title) ?></h3>

        <?= Html::a('Create Role', ['create'], ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel'  => $searchModel,

        'tableOptions' => ['class' => 'table table-bordered table-hover table-striped'],

        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // Display FULL NAME instead of role_id
            [
                'attribute' => 'role_id',
                'label' => 'Assigned User',
                'value' => function ($model) {
                    $user = Users::findOne($model->role_id);
                    return $user ? $user->full_name : 'Unknown User';
                },

                // Add Select2 dropdown filter
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'role_id',
                    'data' => $users,
                    'options' => ['placeholder' => 'Filter by User...'],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'width' => '100%',
                    ],
                ]),
            ],

            'role_name',
            'description:ntext',
            [
                'attribute' => 'created_at',
                'format' => ['date', 'php:Y-m-d H:i'],
            ],
            'status',

            [
                'class' => ActionColumn::className(),
                'header' => 'Actions',
                'urlCreator' => function ($action, Roles $model, $key, $index, $column) {
                    return Url::to([$action, 'role_id' => $model->role_id]);
                },
                'contentOptions' => ['style' => 'width: 120px;'],
            ],
        ],
    ]); ?>

</div>
