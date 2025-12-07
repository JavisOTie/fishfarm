<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\WelfareChecks $model */

$this->title = $model->check_id;
$this->params['breadcrumbs'][] = ['label' => 'Welfare Checks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="welfare-checks-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'check_id' => $model->check_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'check_id' => $model->check_id], [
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
            'check_id',
            'cycle_id',
            'date',
            'condition',
            'notes:ntext',
            'staff_id',
        ],
    ]) ?>

</div>
