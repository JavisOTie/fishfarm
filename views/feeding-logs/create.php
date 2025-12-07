<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FeedingLogs $model */

$this->title = 'Create Feeding Logs';
$this->params['breadcrumbs'][] = ['label' => 'Feeding Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="feeding-logs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
