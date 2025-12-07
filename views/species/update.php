<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Species $model */

$this->title = 'Update Species: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Species', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'species_id' => $model->species_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="species-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
