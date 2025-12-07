<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmUnits $model */

$this->title = 'Create Farm Units';
$this->params['breadcrumbs'][] = ['label' => 'Farm Units', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-units-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
