<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Recommendations $model */

$this->title = 'Create Recommendations';
$this->params['breadcrumbs'][] = ['label' => 'Recommendations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="recommendations-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
