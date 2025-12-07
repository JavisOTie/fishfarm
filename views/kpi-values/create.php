<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\KpiValues $model */

$this->title = 'Create Kpi Values';
$this->params['breadcrumbs'][] = ['label' => 'Kpi Values', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kpi-values-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
