<?php

namespace app\controllers;

use app\models\DashboardModules;
use app\models\DashboardModulesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DashboardModulesController implements the CRUD actions for DashboardModules model.
 */
class DashboardModulesController extends Controller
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
     * Lists all DashboardModules models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DashboardModulesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single DashboardModules model.
     * @param int $module_id Module ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($module_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($module_id),
        ]);
    }

    /**
     * Creates a new DashboardModules model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new DashboardModules();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'module_id' => $model->module_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing DashboardModules model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $module_id Module ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($module_id)
    {
        $model = $this->findModel($module_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'module_id' => $model->module_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing DashboardModules model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $module_id Module ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($module_id)
    {
        $this->findModel($module_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the DashboardModules model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $module_id Module ID
     * @return DashboardModules the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($module_id)
    {
        if (($model = DashboardModules::findOne(['module_id' => $module_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
