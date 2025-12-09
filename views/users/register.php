<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\datetime\DateTimePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Users */

$this->title = 'Register';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('https://media1.giphy.com/media/v1.Y2lkPTc5MGI3NjExbnRybmp5ZG8yeTFjZWwxam9rdHRoNTY0aWdtM2ozZjZoY3JpbW16YyZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/2UJy37UuzDzklXEUtx/giphy.gif') no-repeat center center fixed;
            background-size: cover;
        }

        /* Glassmorphism card */
        .register-card {
            backdrop-filter: blur(15px) saturate(180%);
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 100%;
            max-width: 500px;
        }

        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 48px 0 rgba(31, 38, 135, 0.37);
        }

        .register-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 2rem;
        }

        /* Make all inputs bigger and uniform */
        .form-control, .form-select {
            width: 100%;
            border-radius: 12px;
            background-color: rgba(255,255,255,0.25);
            color: #fff;
            border: none;
            backdrop-filter: blur(5px);
            font-size: 1.2rem;
            padding: 0.75rem 1.2rem;
            box-sizing: border-box;
        }

        .form-control::placeholder {
            color: #eee;
            font-size: 1.2rem;
        }

        .btn-primary {
            font-size: 1.2rem;
            padding: 0.75rem 1.2rem;
            background-color: rgba(0,123,255,0.7);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: rgba(0,123,255,1);
        }

        .text-center a {
            color: #fff;
            text-decoration: underline;
        }

        .text-center a:hover {
            color: #ddd;
        }

        .container-register {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<div class="container container-register">
    <div class="register-card mx-auto">
        <div class="register-title">Create Your Account</div>

        <?php $form = ActiveForm::begin([
            'options' => ['class' => 'needs-validation'],
            'fieldConfig' => [
                'template' => "{input}\n{error}",
                'inputOptions' => ['class' => 'form-control form-control-lg'],
            ],
        ]) ?>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'user_id')->textInput(['placeholder' => 'User ID'])->label(false) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'username')->textInput(['placeholder' => 'Username'])->label(false) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'email')->textInput(['placeholder' => 'Email'])->label(false) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'password_hash')->passwordInput(['placeholder' => 'Password'])->label(false) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'full_name')->textInput(['placeholder' => 'Full Name'])->label(false) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'phone_number')->textInput(['placeholder' => 'Phone Number'])->label(false) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'created_at')->textInput([
            'type' => 'datetime-local',
            'class' => 'form-control form-control-lg'
        ]) ?>
        </div>

        <div class="col-12 mb-3">
            <?= $form->field($model, 'status')->dropDownList([
                'active' => 'Active',
                'inactive' => 'Inactive',
            ], ['prompt' => 'Select Status', 'class' => 'form-select'])->label(false) ?>
        </div>

        <div class="col-12 mt-3">
            <?= Html::submitButton('Register', ['class' => 'btn btn-primary btn-lg w-100']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <p class="text-center mt-3">
            Already have an account? <a href="<?= Yii::$app->urlManager->createUrl(['/site/login']) ?>">Sign In</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
