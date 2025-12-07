<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmUnits $model */

$this->title = 'Update Farm Units: ' . $model->unit_id;
$this->params['breadcrumbs'][] = ['label' => 'Farm Units', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->unit_id, 'url' => ['view', 'unit_id' => $model->unit_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="farm-units-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
