<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\LabTestResults $model */

$this->title = 'Create Lab Test Results';
$this->params['breadcrumbs'][] = ['label' => 'Lab Test Results', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lab-test-results-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
