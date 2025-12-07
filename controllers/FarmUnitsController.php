<?php

namespace app\controllers;

use app\models\FarmUnits;
use app\models\FarmUnitsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FarmUnitsController implements the CRUD actions for FarmUnits model.
 */
class FarmUnitsController extends Controller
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
     * Lists all FarmUnits models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FarmUnitsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FarmUnits model.
     * @param int $unit_id Unit ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($unit_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($unit_id),
        ]);
    }

    /**
     * Creates a new FarmUnits model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FarmUnits();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'unit_id' => $model->unit_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing FarmUnits model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $unit_id Unit ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($unit_id)
    {
        $model = $this->findModel($unit_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'unit_id' => $model->unit_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing FarmUnits model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $unit_id Unit ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($unit_id)
    {
        $this->findModel($unit_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FarmUnits model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $unit_id Unit ID
     * @return FarmUnits the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($unit_id)
    {
        if (($model = FarmUnits::findOne(['unit_id' => $unit_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
