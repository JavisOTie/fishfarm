<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AnalyticsReports $model */

$this->title = 'Create Analytics Reports';
$this->params['breadcrumbs'][] = ['label' => 'Analytics Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="analytics-reports-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
