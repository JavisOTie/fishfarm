<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\WelfareChecks;
use yii\web\NotFoundHttpException;
use app\models\WelfareChecksSearch;

/**
 * WelfareChecksController implements the CRUD actions for WelfareChecks model.
 */
class WelfareChecksController extends Controller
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
                    // Rule for index: accessible to everyone with any RBAC role
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['systemAdmin', 'veterinaryOfficer'],
                    ],

                    // Rule for systemAdmin: full access
                    [   
                         'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['systemAdmin'],
                    ],

                    // Rule for veterinaryOfficer: limited access
                    [
                        'actions' => ['view', 'update', 'delete', 'create'],
                        'allow' => true,
                        'roles' => ['veterinaryOfficer'],
                    ],
                ],
                'denyCallback' => function () {
                    throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
                },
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
     * Lists all WelfareChecks models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new WelfareChecksSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single WelfareChecks model.
     * @param int $check_id Check ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($check_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($check_id),
        ]);
    }

    /**
     * Creates a new WelfareChecks model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new WelfareChecks();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'check_id' => $model->check_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing WelfareChecks model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $check_id Check ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($check_id)
    {
        $model = $this->findModel($check_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'check_id' => $model->check_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing WelfareChecks model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $check_id Check ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($check_id)
    {
        $this->findModel($check_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the WelfareChecks model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $check_id Check ID
     * @return WelfareChecks the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($check_id)
    {
        if (($model = WelfareChecks::findOne(['check_id' => $check_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
