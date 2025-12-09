<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PondsOrCages $model */

$this->title = 'Update Ponds Or Cages: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Ponds Or Cages', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'pond_cage_id' => $model->pond_cage_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="ponds-or-cages-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
