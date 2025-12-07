<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FarmAssets $model */

$this->title = 'Update Farm Assets: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Farm Assets', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'asset_id' => $model->asset_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="farm-assets-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
