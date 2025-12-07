<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\WelfareChecks $model */

$this->title = 'Create Welfare Checks';
$this->params['breadcrumbs'][] = ['label' => 'Welfare Checks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="welfare-checks-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
