<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmRiskAssessments $model */

$this->title = 'Create Farm Risk Assessments';
$this->params['breadcrumbs'][] = ['label' => 'Farm Risk Assessments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-risk-assessments-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
