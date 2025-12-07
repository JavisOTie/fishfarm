<?php

namespace app\controllers;

use app\models\FeedInventory;
use app\models\FeedInventorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FeedInventoryController implements the CRUD actions for FeedInventory model.
 */
class FeedInventoryController extends Controller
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
     * Lists all FeedInventory models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FeedInventorySearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FeedInventory model.
     * @param int $feed_id Feed ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($feed_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($feed_id),
        ]);
    }

    /**
     * Creates a new FeedInventory model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FeedInventory();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'feed_id' => $model->feed_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing FeedInventory model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $feed_id Feed ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($feed_id)
    {
        $model = $this->findModel($feed_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'feed_id' => $model->feed_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing FeedInventory model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $feed_id Feed ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($feed_id)
    {
        $this->findModel($feed_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FeedInventory model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $feed_id Feed ID
     * @return FeedInventory the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($feed_id)
    {
        if (($model = FeedInventory::findOne(['feed_id' => $feed_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
