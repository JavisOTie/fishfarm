<?php

namespace app\controllers;

use app\models\HealthTreatmentLogs;
use app\models\HealthTreatmentLogsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * HealthTreatmentLogsController implements the CRUD actions for HealthTreatmentLogs model.
 */
class HealthTreatmentLogsController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all HealthTreatmentLogs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new HealthTreatmentLogsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single HealthTreatmentLogs model.
     * @param int $treatment_id Treatment ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($treatment_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($treatment_id),
        ]);
    }

    /**
     * Creates a new HealthTreatmentLogs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new HealthTreatmentLogs();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'treatment_id' => $model->treatment_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing HealthTreatmentLogs model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $treatment_id Treatment ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($treatment_id)
    {
        $model = $this->findModel($treatment_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'treatment_id' => $model->treatment_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing HealthTreatmentLogs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $treatment_id Treatment ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($treatment_id)
    {
        $this->findModel($treatment_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the HealthTreatmentLogs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $treatment_id Treatment ID
     * @return HealthTreatmentLogs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($treatment_id)
    {
        if (($model = HealthTreatmentLogs::findOne(['treatment_id' => $treatment_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
