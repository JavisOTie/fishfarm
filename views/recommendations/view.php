<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Recommendations $model */

$this->title = $model->recommendation_id;
$this->params['breadcrumbs'][] = ['label' => 'Recommendations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="recommendations-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'recommendation_id' => $model->recommendation_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'recommendation_id' => $model->recommendation_id], [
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
            'recommendation_id',
            'cycle_id',
            'recommendation_date',
            'type',
            'priority',
            'description:ntext',
            'status',
        ],
    ]) ?>

</div>
