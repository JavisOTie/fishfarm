<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HealthIncidents $model */

$this->title = 'Create Health Incidents';
$this->params['breadcrumbs'][] = ['label' => 'Health Incidents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="health-incidents-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
