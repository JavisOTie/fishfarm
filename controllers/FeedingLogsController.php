<?php

namespace app\controllers;

use app\models\FeedingLogs;
use app\models\FeedingLogsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FeedingLogsController implements the CRUD actions for FeedingLogs model.
 */
class FeedingLogsController extends Controller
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
     * Lists all FeedingLogs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FeedingLogsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FeedingLogs model.
     * @param int $feeding_id Feeding ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($feeding_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($feeding_id),
        ]);
    }

    /**
     * Creates a new FeedingLogs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FeedingLogs();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'feeding_id' => $model->feeding_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing FeedingLogs model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $feeding_id Feeding ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($feeding_id)
    {
        $model = $this->findModel($feeding_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'feeding_id' => $model->feeding_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing FeedingLogs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $feeding_id Feeding ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($feeding_id)
    {
        $this->findModel($feeding_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FeedingLogs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $feeding_id Feeding ID
     * @return FeedingLogs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($feeding_id)
    {
        if (($model = FeedingLogs::findOne(['feeding_id' => $feeding_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
