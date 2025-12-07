<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Recommendations $model */

$this->title = 'Update Recommendations: ' . $model->recommendation_id;
$this->params['breadcrumbs'][] = ['label' => 'Recommendations', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->recommendation_id, 'url' => ['view', 'recommendation_id' => $model->recommendation_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="recommendations-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
