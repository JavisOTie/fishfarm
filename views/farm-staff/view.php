<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FarmStaff $model */

$this->title = $model->staff_id;
$this->params['breadcrumbs'][] = ['label' => 'Farm Staff', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="farm-staff-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'staff_id' => $model->staff_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'staff_id' => $model->staff_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'staff_id',
            'full_name',
            'farm_id',
            'role',
            'email:email',
            'phone_number',
            'date_joined',
            'status',
        ],
    ]) ?>

</div>
