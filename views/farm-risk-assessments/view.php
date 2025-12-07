<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FarmRiskAssessments $model */

$this->title = $model->assessment_id;
$this->params['breadcrumbs'][] = ['label' => 'Farm Risk Assessments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="farm-risk-assessments-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'assessment_id' => $model->assessment_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'assessment_id' => $model->assessment_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'assessment_id',
            'farm_id',
            'assessment_date',
            'risk_level',
            'risk_type',
            'description:ntext',
            'mitigation_plan:ntext',
            'status',
        ],
    ]) ?>

</div>
