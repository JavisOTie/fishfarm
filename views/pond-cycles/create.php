<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PondCycles $model */

$this->title = 'Create Pond Cycles';
$this->params['breadcrumbs'][] = ['label' => 'Pond Cycles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pond-cycles-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
