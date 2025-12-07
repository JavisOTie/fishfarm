<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\KpiValues $model */

$this->title = 'Update Kpi Values: ' . $model->kpi_value_id;
$this->params['breadcrumbs'][] = ['label' => 'Kpi Values', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->kpi_value_id, 'url' => ['view', 'kpi_value_id' => $model->kpi_value_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="kpi-values-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
