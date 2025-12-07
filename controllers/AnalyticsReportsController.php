<?php

namespace app\controllers;

use app\models\AnalyticsReports;
use app\models\AnalyticsReportsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * AnalyticsReportsController implements the CRUD actions for AnalyticsReports model.
 */
class AnalyticsReportsController extends Controller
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
     * Lists all AnalyticsReports models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AnalyticsReportsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AnalyticsReports model.
     * @param int $report_id Report ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($report_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($report_id),
        ]);
    }

    /**
     * Creates a new AnalyticsReports model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new AnalyticsReports();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'report_id' => $model->report_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing AnalyticsReports model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $report_id Report ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($report_id)
    {
        $model = $this->findModel($report_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'report_id' => $model->report_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing AnalyticsReports model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $report_id Report ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($report_id)
    {
        $this->findModel($report_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the AnalyticsReports model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $report_id Report ID
     * @return AnalyticsReports the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($report_id)
    {
        if (($model = AnalyticsReports::findOne(['report_id' => $report_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
