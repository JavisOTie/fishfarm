<?php

namespace app\controllers;

use app\models\PondCycles;
use app\models\PondCyclesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PondCyclesController implements the CRUD actions for PondCycles model.
 */
class PondCyclesController extends Controller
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
     * Lists all PondCycles models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PondCyclesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PondCycles model.
     * @param int $cycle_id Cycle ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($cycle_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($cycle_id),
        ]);
    }

    /**
     * Creates a new PondCycles model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PondCycles();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'cycle_id' => $model->cycle_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PondCycles model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $cycle_id Cycle ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($cycle_id)
    {
        $model = $this->findModel($cycle_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'cycle_id' => $model->cycle_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing PondCycles model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $cycle_id Cycle ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($cycle_id)
    {
        $this->findModel($cycle_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PondCycles model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $cycle_id Cycle ID
     * @return PondCycles the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($cycle_id)
    {
        if (($model = PondCycles::findOne(['cycle_id' => $cycle_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
