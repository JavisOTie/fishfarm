<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\BiosecurityLogs $model */

$this->title = $model->biosecurity_id;
$this->params['breadcrumbs'][] = ['label' => 'Biosecurity Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="biosecurity-logs-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'biosecurity_id' => $model->biosecurity_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'biosecurity_id' => $model->biosecurity_id], [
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
            'biosecurity_id',
            'farm_id',
            'date',
            'check_type',
            'performed_by',
            'result',
            'notes:ntext',
        ],
    ]) ?>

</div>
