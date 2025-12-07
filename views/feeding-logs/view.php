<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FeedingLogs $model */

$this->title = $model->feeding_id;
$this->params['breadcrumbs'][] = ['label' => 'Feeding Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="feeding-logs-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'feeding_id' => $model->feeding_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'feeding_id' => $model->feeding_id], [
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
            'feeding_id',
            'cycle_id',
            'date',
            'feed_type',
            'quantity_kg',
            'staff_id',
            'notes:ntext',
        ],
    ]) ?>

</div>
