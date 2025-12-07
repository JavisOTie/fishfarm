<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmStaff $model */

$this->title = 'Update Farm Staff: ' . $model->staff_id;
$this->params['breadcrumbs'][] = ['label' => 'Farm Staff', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->staff_id, 'url' => ['view', 'staff_id' => $model->staff_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="farm-staff-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
