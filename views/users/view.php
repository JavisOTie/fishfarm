<?php

use yii\helpers\Html;
use kartik\detail\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Users $model */

$this->title = $model->user_id;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>
<div class="users-view container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">User Details: <?= Html::encode($model->username) ?></h5>
            <div>
                <?= Html::a('Update', ['update', 'user_id' => $model->user_id], ['class' => 'btn btn-sm btn-light me-2']) ?>
                <?= Html::a('Delete', ['delete', 'user_id' => $model->user_id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this user?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>

        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'condensed' => true,
                'bordered' => true,
                'striped' => true,
                'responsive' => true,
                'hover' => true,
                'mode' => DetailView::MODE_VIEW,
                'attributes' => [
                    [
                        'attribute' => 'user_id',
                        'label' => 'User ID',
                        'valueColOptions' => ['style' => 'width:50%'],
                    ],
                    [
                        'attribute' => 'username',
                        'label' => 'Username',
                    ],
                    [
                        'attribute' => 'email',
                        'format' => 'email',
                        'label' => 'Email',
                    ],
                    //'password_hash', // hidden for security
                    [
                        'attribute' => 'full_name',
                        'label' => 'Full Name',
                    ],
                    [
                        'attribute' => 'phone_number',
                        'label' => 'Phone Number',
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => ['datetime', 'php:d M Y, H:i'],
                        'label' => 'Created At',
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'Status',
                        'format' => 'raw',
                        'value' => $model->status === 'active' 
                            ? '<span class="badge bg-success">Active</span>' 
                            : '<span class="badge bg-secondary">Inactive</span>',
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
