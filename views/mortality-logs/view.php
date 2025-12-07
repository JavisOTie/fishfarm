<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\MortalityLogs $model */

$this->title = $model->mortality_id;
$this->params['breadcrumbs'][] = ['label' => 'Mortality Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="mortality-logs-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'mortality_id' => $model->mortality_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'mortality_id' => $model->mortality_id], [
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
            'mortality_id',
            'cycle_id',
            'date',
            'quantity',
            'cause',
            'reported_by',
            'notes:ntext',
        ],
    ]) ?>

</div>
