<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\HealthTreatmentLogs $model */

$this->title = $model->treatment_id;
$this->params['breadcrumbs'][] = ['label' => 'Health Treatment Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="health-treatment-logs-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'treatment_id' => $model->treatment_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'treatment_id' => $model->treatment_id], [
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
            'treatment_id',
            'cycle_id',
            'date',
            'treatment_type',
            'medication',
            'dosage',
            'administered_by',
            'notes:ntext',
        ],
    ]) ?>

</div>
