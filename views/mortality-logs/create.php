<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\MortalityLogs $model */

$this->title = 'Create Mortality Logs';
$this->params['breadcrumbs'][] = ['label' => 'Mortality Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mortality-logs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
