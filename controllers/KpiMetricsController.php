<?php

namespace app\controllers;

use app\models\KpiMetrics;
use app\models\KpiMetricsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * KpiMetricsController implements the CRUD actions for KpiMetrics model.
 */
class KpiMetricsController extends Controller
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
     * Lists all KpiMetrics models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new KpiMetricsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single KpiMetrics model.
     * @param int $kpi_id Kpi ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($kpi_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($kpi_id),
        ]);
    }

    /**
     * Creates a new KpiMetrics model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new KpiMetrics();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'kpi_id' => $model->kpi_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing KpiMetrics model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $kpi_id Kpi ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($kpi_id)
    {
        $model = $this->findModel($kpi_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'kpi_id' => $model->kpi_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing KpiMetrics model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $kpi_id Kpi ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($kpi_id)
    {
        $this->findModel($kpi_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the KpiMetrics model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $kpi_id Kpi ID
     * @return KpiMetrics the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($kpi_id)
    {
        if (($model = KpiMetrics::findOne(['kpi_id' => $kpi_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
