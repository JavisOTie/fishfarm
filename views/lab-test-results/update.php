<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\LabTestResults $model */

$this->title = 'Update Lab Test Results: ' . $model->test_id;
$this->params['breadcrumbs'][] = ['label' => 'Lab Test Results', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->test_id, 'url' => ['view', 'test_id' => $model->test_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lab-test-results-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
