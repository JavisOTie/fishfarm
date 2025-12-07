<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DashboardModules $model */

$this->title = 'Create Dashboard Modules';
$this->params['breadcrumbs'][] = ['label' => 'Dashboard Modules', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="dashboard-modules-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
