<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HarvestRecords $model */

$this->title = 'Create Harvest Records';
$this->params['breadcrumbs'][] = ['label' => 'Harvest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="harvest-records-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
