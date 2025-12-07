<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockingRecords $model */

$this->title = 'Create Stocking Records';
$this->params['breadcrumbs'][] = ['label' => 'Stocking Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stocking-records-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
