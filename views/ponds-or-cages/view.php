<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PondsOrCages $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Ponds Or Cages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="ponds-or-cages-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'pond_cage_id' => $model->pond_cage_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'pond_cage_id' => $model->pond_cage_id], [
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
            'pond_cage_id',
            'unit_id',
            'name',
            'type',
            'size_m2',
            'depth_m',
            'created_at',
            'status',
        ],
    ]) ?>

</div>
