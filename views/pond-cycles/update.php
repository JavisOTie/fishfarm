<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PondCycles $model */

$this->title = 'Update Pond Cycles: ' . $model->cycle_id;
$this->params['breadcrumbs'][] = ['label' => 'Pond Cycles', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->cycle_id, 'url' => ['view', 'cycle_id' => $model->cycle_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="pond-cycles-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
