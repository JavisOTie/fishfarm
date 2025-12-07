<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Farms $model */

$this->title = $model->farm_id;
$this->params['breadcrumbs'][] = ['label' => 'Farms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="farms-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'farm_id' => $model->farm_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'farm_id' => $model->farm_id], [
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
            'farm_id',
            'farm_name',
            'location',
            'owner_id',
            'size_hectares',
            'created_at',
            'status',
        ],
    ]) ?>

</div>
