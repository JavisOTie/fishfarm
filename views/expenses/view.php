<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Expenses $model */

$this->title = $model->expense_id;
$this->params['breadcrumbs'][] = ['label' => 'Expenses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="expenses-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'expense_id' => $model->expense_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'expense_id' => $model->expense_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'expense_id',
            'farm_id',
            'category_id',
            'amount',
            'expense_date',
            'description:ntext',
            'staff_id',
        ],
    ]) ?>

</div>
