<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\BiosecurityLogs;
use yii\web\NotFoundHttpException;
use app\models\BiosecurityLogsSearch;

/**
 * BiosecurityLogsController implements the CRUD actions for BiosecurityLogs model.
 */
class BiosecurityLogsController extends Controller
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
     * Lists all BiosecurityLogs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BiosecurityLogsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single BiosecurityLogs model.
     * @param int $biosecurity_id Biosecurity ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($biosecurity_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($biosecurity_id),
        ]);
    }

    /**
     * Creates a new BiosecurityLogs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new BiosecurityLogs();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'biosecurity_id' => $model->biosecurity_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing BiosecurityLogs model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $biosecurity_id Biosecurity ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($biosecurity_id)
    {
        $model = $this->findModel($biosecurity_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'biosecurity_id' => $model->biosecurity_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing BiosecurityLogs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $biosecurity_id Biosecurity ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($biosecurity_id)
    {
        $this->findModel($biosecurity_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the BiosecurityLogs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $biosecurity_id Biosecurity ID
     * @return BiosecurityLogs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($biosecurity_id)
    {
        if (($model = BiosecurityLogs::findOne(['biosecurity_id' => $biosecurity_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
