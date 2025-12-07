<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmStaff $model */

$this->title = 'Create Farm Staff';
$this->params['breadcrumbs'][] = ['label' => 'Farm Staff', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-staff-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
