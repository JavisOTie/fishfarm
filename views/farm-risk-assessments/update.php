<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmRiskAssessments $model */

$this->title = 'Update Farm Risk Assessments: ' . $model->assessment_id;
$this->params['breadcrumbs'][] = ['label' => 'Farm Risk Assessments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->assessment_id, 'url' => ['view', 'assessment_id' => $model->assessment_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="farm-risk-assessments-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
