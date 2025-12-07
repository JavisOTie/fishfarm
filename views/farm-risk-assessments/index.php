<?php

use app\models\FarmRiskAssessments;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FarmRiskAssessmentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Farm Risk Assessments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="farm-risk-assessments-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Farm Risk Assessments', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'assessment_id',
            'farm_id',
            'assessment_date',
            'risk_level',
            'risk_type',
            //'description:ntext',
            //'mitigation_plan:ntext',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FarmRiskAssessments $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'assessment_id' => $model->assessment_id]);
                 }
            ],
        ],
    ]); ?>


</div>
