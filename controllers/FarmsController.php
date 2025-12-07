<?php

namespace app\controllers;

use app\models\Farms;
use app\models\FarmsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FarmsController implements the CRUD actions for Farms model.
 */
class FarmsController extends Controller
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
     * Lists all Farms models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FarmsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Farms model.
     * @param int $farm_id Farm ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($farm_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($farm_id),
        ]);
    }

    /**
     * Creates a new Farms model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Farms();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'farm_id' => $model->farm_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Farms model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $farm_id Farm ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($farm_id)
    {
        $model = $this->findModel($farm_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'farm_id' => $model->farm_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Farms model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $farm_id Farm ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($farm_id)
    {
        $this->findModel($farm_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Farms model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $farm_id Farm ID
     * @return Farms the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($farm_id)
    {
        if (($model = Farms::findOne(['farm_id' => $farm_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
