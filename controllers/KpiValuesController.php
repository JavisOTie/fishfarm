<?php

namespace app\controllers;

use app\models\KpiValues;
use app\models\KpiValuesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * KpiValuesController implements the CRUD actions for KpiValues model.
 */
class KpiValuesController extends Controller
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
     * Lists all KpiValues models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new KpiValuesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single KpiValues model.
     * @param int $kpi_value_id Kpi Value ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($kpi_value_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($kpi_value_id),
        ]);
    }

    /**
     * Creates a new KpiValues model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new KpiValues();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'kpi_value_id' => $model->kpi_value_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing KpiValues model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $kpi_value_id Kpi Value ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($kpi_value_id)
    {
        $model = $this->findModel($kpi_value_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'kpi_value_id' => $model->kpi_value_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing KpiValues model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $kpi_value_id Kpi Value ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($kpi_value_id)
    {
        $this->findModel($kpi_value_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the KpiValues model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $kpi_value_id Kpi Value ID
     * @return KpiValues the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($kpi_value_id)
    {
        if (($model = KpiValues::findOne(['kpi_value_id' => $kpi_value_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
