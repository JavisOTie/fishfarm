<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BiosecurityLogs $model */

$this->title = 'Create Biosecurity Logs';
$this->params['breadcrumbs'][] = ['label' => 'Biosecurity Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="biosecurity-logs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
