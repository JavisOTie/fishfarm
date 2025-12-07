<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HarvestRecords $model */

$this->title = 'Update Harvest Records: ' . $model->harvest_id;
$this->params['breadcrumbs'][] = ['label' => 'Harvest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->harvest_id, 'url' => ['view', 'harvest_id' => $model->harvest_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="harvest-records-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
