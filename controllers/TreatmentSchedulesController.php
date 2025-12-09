<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\TreatmentSchedules;
use yii\web\NotFoundHttpException;
use app\models\TreatmentSchedulesSearch;

/**
 * TreatmentSchedulesController implements the CRUD actions for TreatmentSchedules model.
 */
class TreatmentSchedulesController extends Controller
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
     * Lists all TreatmentSchedules models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TreatmentSchedulesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TreatmentSchedules model.
     * @param int $schedule_id Schedule ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($schedule_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($schedule_id),
        ]);
    }

    /**
     * Creates a new TreatmentSchedules model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new TreatmentSchedules();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'schedule_id' => $model->schedule_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing TreatmentSchedules model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $schedule_id Schedule ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($schedule_id)
    {
        $model = $this->findModel($schedule_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'schedule_id' => $model->schedule_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TreatmentSchedules model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $schedule_id Schedule ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($schedule_id)
    {
        $this->findModel($schedule_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TreatmentSchedules model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $schedule_id Schedule ID
     * @return TreatmentSchedules the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($schedule_id)
    {
        if (($model = TreatmentSchedules::findOne(['schedule_id' => $schedule_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
