<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PondsOrCages $model */

$this->title = 'Create Ponds Or Cages';
$this->params['breadcrumbs'][] = ['label' => 'Ponds Or Cages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ponds-or-cages-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
