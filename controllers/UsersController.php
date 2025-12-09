<?php

namespace app\controllers;
use Yii;
use app\models\Users;
use yii\web\Controller;
use app\models\UsersSearch;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;

/**
 * UsersController implements the CRUD actions for Users model.
 */
class UsersController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
{
    return array_merge(
        parent::behaviors(),
        [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    
                    [
                    'actions' => ['register', 'login'], // allow guests to register/login
                    'allow' => true,
                    'roles' => ['?'], // guests
                ],
                    [
                        'allow' => true,
                        'roles' => ['@'], // only logged-in users
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]
    );
}


    /**
     * Lists all Users models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UsersSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Users model.
     * @param string $user_id User ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($user_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($user_id),
        ]);
    }

    /**
     * Creates a new Users model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Users();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Users model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $user_id User ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($user_id)
    {
        $model = $this->findModel($user_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Users model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $user_id User ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($user_id)
    {
        $this->findModel($user_id)->delete();

        return $this->redirect(['index']);
    }
public function actionRegister()
{
    $this->layout = 'login'; // use login layout

    $model = new Users();

    if ($model->load(Yii::$app->request->post())) {

        // Set password hash properly
        if (!empty($model->password_hash)) {
            $model->setPassword($model->password_hash);
        }

        // Set created_at timestamp
        $model->created_at = date('Y-m-d H:i:s');
        $model->status = 'active';

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Account created successfully. Please login.');
            return $this->redirect(['site/login']);
        }
    }

    // VERY IMPORTANT — RENDER THE REGISTRATION FORM
    return $this->render('register', [
        'model' => $model,
    ]);
}

public function actionGetFullName()
{
    if (Yii::$app->user->isGuest) {
        return 'Guest';
    }

    /** @var \app\models\Users $user */
    $user = Yii::$app->user->identity;

    return $user->full_name ?: $user->username ?: $user->user_id;
}
    /**
     * Finds the Users model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $user_id User ID
     * @return Users the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($user_id)
    {
        if (($model = Users::findOne(['user_id' => $user_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
