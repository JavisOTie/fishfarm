<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\HealthIncidents $model */

$this->title = $model->incident_id;
$this->params['breadcrumbs'][] = ['label' => 'Health Incidents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="health-incidents-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'incident_id' => $model->incident_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'incident_id' => $model->incident_id], [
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
            'incident_id',
            'cycle_id',
            'date',
            'incident_type',
            'description:ntext',
            'staff_id',
            'resolution:ntext',
        ],
    ]) ?>

</div>
