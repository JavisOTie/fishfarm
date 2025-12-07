<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PondCycles $model */

$this->title = $model->cycle_id;
$this->params['breadcrumbs'][] = ['label' => 'Pond Cycles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="pond-cycles-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'cycle_id' => $model->cycle_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'cycle_id' => $model->cycle_id], [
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
            'cycle_id',
            'pond_cage_id',
            'species_id',
            'start_date',
            'end_date',
            'initial_stock',
            'current_stock',
            'status',
        ],
    ]) ?>

</div>
