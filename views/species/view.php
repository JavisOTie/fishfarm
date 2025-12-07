<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Species $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Species', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="species-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'species_id' => $model->species_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'species_id' => $model->species_id], [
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
            'species_id',
            'name',
            'common_name',
            'description:ntext',
            'optimal_temp',
            'optimal_ph',
            'created_at',
        ],
    ]) ?>

</div>
