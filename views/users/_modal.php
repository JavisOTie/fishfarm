<?php

use kartik\detail\DetailView;

/** @var app\models\Users $model */

?>

<?= DetailView::widget([
    'model' => $model,
    'condensed' => true,
    'bordered' => true,
    'striped' => true,
    'responsive' => true,
    'hover' => true,
    'mode' => DetailView::MODE_VIEW,
    'attributes' => [
        'user_id',
        'username',
        ['attribute' => 'email', 'format' => 'email'],
        //'password_hash', // optional
        'full_name',
        'phone_number',
        ['attribute' => 'created_at', 'format' => ['datetime', 'php:d M Y, H:i']],
        'status',
    ],
]);
