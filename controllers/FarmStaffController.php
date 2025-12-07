<?php

namespace app\controllers;

use app\models\FarmStaff;
use app\models\FarmStaffSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FarmStaffController implements the CRUD actions for FarmStaff model.
 */
class FarmStaffController extends Controller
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
     * Lists all FarmStaff models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FarmStaffSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FarmStaff model.
     * @param string $staff_id Staff ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($staff_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($staff_id),
        ]);
    }

    /**
     * Creates a new FarmStaff model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FarmStaff();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'staff_id' => $model->staff_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing FarmStaff model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $staff_id Staff ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($staff_id)
    {
        $model = $this->findModel($staff_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'staff_id' => $model->staff_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing FarmStaff model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $staff_id Staff ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($staff_id)
    {
        $this->findModel($staff_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FarmStaff model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $staff_id Staff ID
     * @return FarmStaff the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($staff_id)
    {
        if (($model = FarmStaff::findOne(['staff_id' => $staff_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
