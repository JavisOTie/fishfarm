<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BiosecurityLogs $model */

$this->title = 'Update Biosecurity Logs: ' . $model->biosecurity_id;
$this->params['breadcrumbs'][] = ['label' => 'Biosecurity Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->biosecurity_id, 'url' => ['view', 'biosecurity_id' => $model->biosecurity_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="biosecurity-logs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
