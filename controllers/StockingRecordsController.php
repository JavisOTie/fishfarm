<?php

namespace app\controllers;

use app\models\StockingRecords;
use app\models\StockingRecordsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * StockingRecordsController implements the CRUD actions for StockingRecords model.
 */
class StockingRecordsController extends Controller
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
     * Lists all StockingRecords models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new StockingRecordsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single StockingRecords model.
     * @param int $stocking_id Stocking ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($stocking_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($stocking_id),
        ]);
    }

    /**
     * Creates a new StockingRecords model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new StockingRecords();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'stocking_id' => $model->stocking_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing StockingRecords model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $stocking_id Stocking ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($stocking_id)
    {
        $model = $this->findModel($stocking_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'stocking_id' => $model->stocking_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing StockingRecords model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $stocking_id Stocking ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($stocking_id)
    {
        $this->findModel($stocking_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the StockingRecords model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $stocking_id Stocking ID
     * @return StockingRecords the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($stocking_id)
    {
        if (($model = StockingRecords::findOne(['stocking_id' => $stocking_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
