<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\LabTestResults;
use yii\web\NotFoundHttpException;
use app\models\LabTestResultsSearch;

/**
 * LabTestResultsController implements the CRUD actions for LabTestResults model.
 */
class LabTestResultsController extends Controller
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
     * Lists all LabTestResults models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LabTestResultsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single LabTestResults model.
     * @param int $test_id Test ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($test_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($test_id),
        ]);
    }

    /**
     * Creates a new LabTestResults model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new LabTestResults();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'test_id' => $model->test_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing LabTestResults model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $test_id Test ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($test_id)
    {
        $model = $this->findModel($test_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'test_id' => $model->test_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing LabTestResults model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $test_id Test ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($test_id)
    {
        $this->findModel($test_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the LabTestResults model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $test_id Test ID
     * @return LabTestResults the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($test_id)
    {
        if (($model = LabTestResults::findOne(['test_id' => $test_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
