<?php

namespace app\controllers;

use app\models\WaterQualityLogs;
use app\models\WaterQualityLogsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * WaterQualityLogsController implements the CRUD actions for WaterQualityLogs model.
 */
class WaterQualityLogsController extends Controller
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
     * Lists all WaterQualityLogs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new WaterQualityLogsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single WaterQualityLogs model.
     * @param int $water_quality_id Water Quality ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($water_quality_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($water_quality_id),
        ]);
    }

    /**
     * Creates a new WaterQualityLogs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new WaterQualityLogs();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'water_quality_id' => $model->water_quality_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing WaterQualityLogs model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $water_quality_id Water Quality ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($water_quality_id)
    {
        $model = $this->findModel($water_quality_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'water_quality_id' => $model->water_quality_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing WaterQualityLogs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $water_quality_id Water Quality ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($water_quality_id)
    {
        $this->findModel($water_quality_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the WaterQualityLogs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $water_quality_id Water Quality ID
     * @return WaterQualityLogs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($water_quality_id)
    {
        if (($model = WaterQualityLogs::findOne(['water_quality_id' => $water_quality_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
