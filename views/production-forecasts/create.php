<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductionForecasts $model */

$this->title = 'Create Production Forecasts';
$this->params['breadcrumbs'][] = ['label' => 'Production Forecasts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="production-forecasts-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
