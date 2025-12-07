<?php

namespace app\controllers;

use app\models\MortalityLogs;
use app\models\MortalityLogsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MortalityLogsController implements the CRUD actions for MortalityLogs model.
 */
class MortalityLogsController extends Controller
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
     * Lists all MortalityLogs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new MortalityLogsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MortalityLogs model.
     * @param int $mortality_id Mortality ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($mortality_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($mortality_id),
        ]);
    }

    /**
     * Creates a new MortalityLogs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new MortalityLogs();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'mortality_id' => $model->mortality_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing MortalityLogs model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $mortality_id Mortality ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($mortality_id)
    {
        $model = $this->findModel($mortality_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'mortality_id' => $model->mortality_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing MortalityLogs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $mortality_id Mortality ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($mortality_id)
    {
        $this->findModel($mortality_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the MortalityLogs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $mortality_id Mortality ID
     * @return MortalityLogs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($mortality_id)
    {
        if (($model = MortalityLogs::findOne(['mortality_id' => $mortality_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
