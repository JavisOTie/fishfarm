<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockingRecords $model */

$this->title = 'Update Stocking Records: ' . $model->stocking_id;
$this->params['breadcrumbs'][] = ['label' => 'Stocking Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->stocking_id, 'url' => ['view', 'stocking_id' => $model->stocking_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stocking-records-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
